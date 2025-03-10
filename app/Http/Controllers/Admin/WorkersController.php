<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreWorkersRequest;
use App\Models\Accommodation;
use App\Models\AdsGate;
use App\Models\Gender;
use App\Models\Location;
use App\Models\Nationality;
use App\Models\Postion;
use App\Models\ResidenceStatus;
use App\Models\Worker;
use App\Models\WorkerDetail;
use Exception;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkersController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    

    $workers = Worker::paginate(10);

    return view('pages.workers.index', compact('workers'));

  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    $workers = Worker::all();
    $genders = Gender::all();
    $nationalities = Nationality::all();
    $locations = Location::all();
    $postions = Postion::all();
    $accommodations = Accommodation::all();
    $AdsGates = AdsGate::all();
    $residences = ResidenceStatus::all();
    

    return view('pages.workers.create', compact('workers', 'genders', 'accommodations', 'AdsGates', 'nationalities', 'locations', 'postions', 'residences'));
    
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreWorkersRequest $request)
  {

    $Workers = new Worker();

    $Workers ->worker_name = $request ->worker_name;
    $Workers ->residence_num = $request ->residence_num;
    $Workers ->residence_date = $request ->residence_date;
    $Workers ->residence_status_id = $request ->residence_status_id;

    $Details = new WorkerDetail();
    
    $Details ->dop = $request ->dop;
    $Details ->gender_id = $request ->gender_id;
    $Details ->phone_number = $request ->phone_number;
    $Details ->nationality = $request ->nationality;
    $Details ->postion = $request ->postion;
    $Details ->number_of_transfer = $request ->number_of_transfer;
    $Details ->location = $request ->location;
    $Details ->current_salary = $request ->current_salary;
    $Details ->asking_sallary = $request ->asking_sallary;
    $Details ->accommodation = $request ->accommodation;
    $Details ->IBAN = $request ->IBAN;
    $Details ->email = $request ->email;
    $Details ->outsource_reference = $request ->outsource_reference;
    $Details ->ads_gate_id = $request ->ads_gate_id;
    $Details ->cv_file = $request ->cv_file;
    $Details ->profile_image = $request ->profile_image;
    $Details ->user_id = Auth::user()->id;


    $cv_file = $request->hasFile('cv_file');
    $profile_image_file = $request->hasFile('profile_image');

    if($cv_file || $profile_image_file)
    {
        $FileUpload_cv = $request ->file('cv_file');
        $FileUpload_pi = $request ->file('profile_image');

        $path_cv = $FileUpload_cv ->store('uploads/worker/', ['disk' => 'public',]);
        $path_pi = $FileUpload_pi ->store('uploads/worker/', ['disk' => 'public',]);

        if($path_cv || $path_pi)
        {
            $Details ->cv_file = $path_cv;
            $Details ->profile_image = $path_pi;
        }
    }


    try{

      if($Workers ->save())
      {
          $Details ->worker_id = $Workers ->id;

          if($Details ->save())
          {
            toastr()->success(trans('pages/workers/message.message_create_success'));
            return redirect()->route('workers.index');
          }
      }
      else
      {
        toastr()->error(trans('pages/workers/message.message_create_failed'));
        return redirect()->route('workers.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    $workers = Worker::findOrFail($id);
    $genders = Gender::all();
    $nationalities = Nationality::all();
    $locations = Location::all();
    $postions = Postion::all();
    $accommodations = Accommodation::all();
    $AdsGates = AdsGate::all();
    $residences = ResidenceStatus::all();
    

    return view('pages.workers.show', compact('workers', 'genders', 'accommodations', 'AdsGates', 'nationalities', 'locations', 'postions', 'residences'));
    
    
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    $workers = Worker::findOrFail($id);
    $genders = Gender::all();
    $nationalities = Nationality::all();
    $locations = Location::all();
    $postions = Postion::all();
    $accommodations = Accommodation::all();
    $AdsGates = AdsGate::all();
    $residences = ResidenceStatus::all();
    

    return view('pages.workers.edit', compact('workers', 'genders', 'accommodations', 'AdsGates', 'nationalities', 'locations', 'postions', 'residences'));
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update($id, StoreWorkersRequest $request)
  {

    $Workers =  Worker::findOrFail($id);

    $Workers ->worker_name = $request ->worker_name;
    $Workers ->residence_num = $request ->residence_num;
    $Workers ->residence_date = $request ->residence_date;
    $Workers ->residence_status_id = $request ->residence_status_id;

    $Details = WorkerDetail::where('Worker_id',  $id)->firstOrFail();
    
    $Details ->dop = $request ->dop;
    $Details ->gender_id = $request ->gender_id;
    $Details ->phone_number = $request ->phone_number;
    $Details ->nationality = $request ->nationality;
    $Details ->postion = $request ->postion;
    $Details ->number_of_transfer = $request ->number_of_transfer;
    $Details ->location = $request ->location;
    $Details ->current_salary = $request ->current_salary;
    $Details ->asking_sallary = $request ->asking_sallary;
    $Details ->accommodation = $request ->accommodation;
    $Details ->IBAN = $request ->IBAN;
    $Details ->email = $request ->email;
    $Details ->outsource_reference = $request ->outsource_reference;
    $Details ->ads_gate_id = $request ->ads_gate_id;
    $Details ->user_id = Auth::user()->id;


    $cv_file = $request->hasFile('cv_file');
    $profile_image_file = $request->hasFile('profile_image');

    if($cv_file || $profile_image_file)
    {
        $cv_file_old_file = $Details ->cv_file;
        $profile_image_old_file = $Details ->profile_image;


        if($cv_file_old_file || $profile_image_old_file)
        {
            Storage::disk('public')->delete($cv_file_old_file);
            Storage::disk('public')->delete($profile_image_old_file);
        }
        $FileUpload_cv = $request ->file('cv_file');
        $FileUpload_pi = $request ->file('profile_image');

        $path_cv = $FileUpload_cv ->store('uploads/worker/', ['disk' => 'public',]);
        $path_pi = $FileUpload_pi ->store('uploads/worker/', ['disk' => 'public',]);

        if($path_cv || $path_pi)
        {
            $Details ->cv_file = $path_cv;
            $Details ->profile_image = $path_pi;
        }
    }


    try{

      if($Workers ->save())
      {
          $Details ->worker_id = $Workers ->id;

          if($Details ->save())
          {
            toastr()->success(trans('pages/workers/message.message_update_success'));
            return redirect()->route('workers.index');
          }
      }
      else
      {
        toastr()->error(trans('pages/workers/message.message_update_failed'));
        return redirect()->route('workers.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
      $worker = Worker::findOrFail($id);
  
      if (!$worker) {
          return response()->json(['message' => 'العامل غير موجود'], 404);
      }
  
      // حذف جميع البيانات المرتبطة بالعامل فقط
      $worker->acceptanceArrays()->delete();
      $worker->contracts()->delete();
      $worker->interviewWorkers()->delete();
      $worker->ratingArrays()->delete();
      $worker->rejectionArray()->delete();
  
      // حذف العامل نفسه
      $worker->delete();
  
      return response()->json(['message' => 'تم حذف العامل وكل البيانات المرتبطة به بنجاح']);
  }
  
  
}

?>