<?php 

namespace App\Repository\Client;

use App\Models\Client;
use App\Repository\Interfaces\BaseRepository;


  
class ClientRepository extends BaseRepository implements ClientRepositoryInterface
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    public function getAll()
    {
        return $this ->model;
    }

    
}
