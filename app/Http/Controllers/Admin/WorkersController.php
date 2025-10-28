<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Worker\WorkerDetailsDTO;
use App\DTOs\Worker\WorkerDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreWorkersRequest;
use App\Imports\WorkersImport;
use App\Models\AdsGate;
use App\Models\Gender;
use App\Models\Postion;
use App\Models\ResidenceStatus;
use App\Models\Worker;
use App\Models\WorkerDetail;
use App\Services\Worker\WorkerService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;


class WorkersController extends Controller 
{
    protected $workerService;

    public function __construct(WorkerService $workerService)
    {
        $this->workerService = $workerService;


        $this->middleware('permission:Workers', ['only' => ['index']]);
        $this->middleware('permission:Create Worker', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit Worker', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Show Worker', ['only' => ['show']]);
        $this->middleware('permission:Delete Worker', ['only' => ['destroy']]);
        $this->middleware('permission:Import Worker', ['only' => ['import']]);

    }

    public function index(Request $request)
    {
        $workers = $this->workerService->getAllWorkers()->paginate(10);

        return view('pages.workers.index', compact('workers'));
    }

    public function create()
    {
        $workers = $this->workerService->getAllWorkers();
        $genders = Gender::all();
        $AdsGates = AdsGate::all();
        $residences = ResidenceStatus::all();
        $postions = Postion::all();
        
        return view('pages.workers.create', compact('workers', 'genders', 'AdsGates', 'residences', 'postions'));
    }

    private function storeFile(Request $request, string $fieldName)
    {
        if ($request->hasFile($fieldName) && $request->file($fieldName)->isValid()) {
            return $request->file($fieldName)->store('workers_uploads', 'public');
        }
        return null; // تأكد من إرجاع قيمة حتى لو لم يتم رفع الملف
    }

    public function store(StoreWorkersRequest $request)
    {
        $CvfilePath = $this->storeFile($request, 'cv_file') ?? null;
        $ProfilefilePath = $this->storeFile($request, 'profile_image') ?? null;
        
        $workerDTO = WorkerDTO::fromArray($request->validated());
        $detilsDTO = WorkerDetailsDTO::fromArray(array_merge($request->all(), [
            'cv_file' => $CvfilePath, 
            'profile_image' => $ProfilefilePath
        ]));

        if ($this->workerService->createWorker($workerDTO, $detilsDTO)) {
            toastr()->success(trans('pages/workers/message.message_create_success'));
            return redirect()->route('workers.index');
        }
    }

  
    public function edit($id)
    {
        $workers = $this->workerService->getWorkerById($id);
        $genders = Gender::all();
        $AdsGates = AdsGate::all();
        $residences = ResidenceStatus::all();
        $postions = Postion::all();

        
        return view('pages.workers.edit', compact('workers', 'genders', 'AdsGates', 'residences', 'postions'));
    }



    public function update(StoreWorkersRequest $request, $id)
    {
        $CvfilePath = $this->storeFile($request, 'cv_file') ?? null;
        $ProfilefilePath = $this->storeFile($request, 'profile_image') ?? null;

        $workerDTO = WorkerDTO::fromArray($request->validated());

        $detailsDTO = WorkerDetailsDTO::fromArray(array_merge($request->all(), [
            'cv_file' => $CvfilePath, 
            'profile_image' => $ProfilefilePath
        ]));

        if ($this->workerService->updateWorker($id, $workerDTO, $detailsDTO)) {
            toastr()->success(trans('pages/workers/message.message_create_success'));
            return redirect()->route('workers.index');
        }
    }

    public function destroy($id)
    {
        try {
            // استدعاء الدالة في الـ WorkerService لحذف العامل
            $this->workerService->deleteWorkerById($id);

            toastr()->success(trans('pages/workers/message.message_delete_success'));
            return redirect()->route('workers.index');
        } catch (Exception $e) {
            toastr()->error(trans('pages/workers/message.message_delete_failed'));
            return redirect()->route('workers.index');
        }
    }

    
    public function showForm()
    {
        return view('pages/workers.import-workers');
    }
    public function import(Request $request)
    {

        $request->validate([
            'accel_file' => 'required|mimes:xlsx,xls,csv|max:2048', // السماح فقط بملفات Excel
        ]);

        try {
            Excel::import(new WorkersImport, $request->file('accel_file'));
    
            toastr()->success(trans('pages/workers/message.Workers_were_successfully_imported'));
            return redirect()->route('workers.index');
        } catch (Exception $e) {
            toastr()->success(message: trans('pages/workers/message.Failure_to_import_workers') . $e->getMessage());
            return redirect()->route('workers.index');
        }

    }

    public function cv_file_download($id)
    {
        try {
            // البحث عن تفاصيل العامل
            $details = WorkerDetail::where('worker_id', $id)->firstOrFail();
    
            // التأكد من أن هناك ملف محفوظ في قاعدة البيانات
                if (!$details->cv_file) {
                    return redirect()->back()->with('error', 'File does not exist');
                }
    
            $filePath = "workers_uploads/{$details->cv_file}";
    
            // التحقق من وجود الملف في التخزين
            if (!Storage::disk('public')->exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File does not exist.'
                ], 404);
            }
    
            // تحميل الملف
            return response()->download(storage_path("app/public/{$filePath}"));
    
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    

    public function profile_image_download($id, Request $request)
    {
        $details = WorkerDetail::where('worker_id', '=', $id)->firstOrFail();
        $filePath = $details->profile_image;
    
        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No profile image found for this worker.'
                ], 404);
            }
    
            return redirect()->back()->with('error', 'No profile image found for this worker.');
        }
    
        return response()->download(storage_path("app/public/{$filePath}"));
    }
    


}

?>
