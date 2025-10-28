<?php

namespace App\Services\Client;

use App\DTOs\Client\ClientDTO;
use App\Repository\Client\ClientRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Storage;

class ClientService
{
    protected $clientRepository;

    public function __construct(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    public function getAllClients()
    {
        return $this->clientRepository->getAll();
    }

    public function getClientById($id)
    {
        try {
            return $this ->clientRepository->findById($id);   
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/clients/labels.message_findById'));
            
        }
    }

    public function createClient(ClientDTO $clientDTO)
    {
        try {
            return $this->clientRepository->create($clientDTO->toArray());
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/clients/labels.message_create_failed'));
            
        }
    }

    public function updateClient($id, ClientDTO $clientDTO)
{
    try {
        // ✅ استرجاع العميل القديم
        $client = $this->clientRepository->findById($id);
        if (!$client) {
            throw new Exception(trans('pages/clients/labels.message_findById'));
        }

        // ✅ تحديث الملف إذا تم رفع ملف جديد
        $filePath = $client->CR_upoad;
        if (request()->hasFile('CR_upoad')) {
            $filePath = request()->file('CR_upoad')->store('clients_uploads', 'public');
        }

        // ✅ تحديث البيانات
        $updatedData = array_merge($clientDTO->toArray(), ['CR_upoad' => $filePath]);

        return $this->clientRepository->update($id, $updatedData);
    } catch (Exception $e) {
        Log::error($e->getMessage());
        throw new Exception(trans('pages/clients/labels.message_edit_failed'));
    }
}


public function deleteClient($id)
{
    try {
        // ✅ التحقق من وجود العميل
        $client = $this->clientRepository->findById($id);
        if (!$client) {
            throw new Exception(trans('pages/clients/default.breadcrumb_home'));
        }

        // ✅ حذف ملف السجل التجاري إذا كان موجودًا
        if ($client->CR_upoad && Storage::disk('public')->exists($client->CR_upoad)) {
            Storage::disk('public')->delete($client->CR_upoad);
        }

        // ✅ حذف العميل
        return $this->clientRepository->delete($id);
    } catch (Exception $e) {
        Log::error($e->getMessage());
        throw new Exception(trans('pages/clients/labels.message_delete_failed'));
    }
}



}
