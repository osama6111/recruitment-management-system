<?php 

namespace App\Repository;

interface RatingRepositoryInterface

{

    public function allRatings();
    public function RatingById($rating_id);

    public function StoreWorkerRatings(array $workerIds, array $ratingStatuses);








}