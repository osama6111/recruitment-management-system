<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreClientsRequest;
use App\Services\Client\ClientService;
use App\DTOs\Client\ClientDTO;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class ClientsController extends Controller 
{
    protected $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;

        $this->middleware('permission:Clients', ['only' => ['index']]);
        $this->middleware('permission:Create Client', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit Client', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Delete Client', ['only' => ['destroy']]);
  
    }

    public function index()
    {
        $clients = $this->clientService->getAllClients()->paginate(10);
        return view('pages.clients.index', compact('clients'));
    }

    // public function show($id)
    // {
    //     $clients = $this->clientService->getAllClients();
    //     return view('pages.clients.show', compact('clients'));
    // }
    
    public function store(StoreClientsRequest $request)
    {
        $filePath = $request->file('CR_upoad')->store('clients_uploads', 'public');

        $clientDTO = ClientDTO::fromArray(array_merge($request->validated(), ['CR_upoad' => $filePath]));

        if ($this->clientService->createClient($clientDTO)) {
            toastr()->success(trans('pages/clients/message.message_create_success'));
            return redirect()->route('clients.index');
        }
    }

    public function update(StoreClientsRequest $request, $id)
    {

        
        $clientDTO = ClientDTO::fromArray($request->validated());

        if ($this->clientService->updateClient($id, $clientDTO)) {
            toastr()->success(trans('pages/clients/message.message_edit_success'));
            return redirect()->route('clients.index');
        }
    }

    public function destroy($id)
    {
        if ($this->clientService->deleteClient($id)) {
            toastr()->success(trans('pages/clients/message.message_delete_success'));
            return redirect()->route('clients.index');
        }
    }

    public function cr_upoad_download($id)
    {
        $client = Client::findOrFail($id);
        $filePath = $client->CR_upoad;

        if (!Storage::disk('public')->exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File Not Exsist'
            ], 404);
        }

        return response()->download(storage_path("app/public/{$filePath}"));
    }
}
