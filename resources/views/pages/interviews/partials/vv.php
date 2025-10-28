public function edit($id)
{
    // استرجاع البيانات المحفوظة عند الرجوع `back()`
    $oldData = session()->getOldInput();  

    // تجهيز البيانات إذا كانت موجودة
    $workerIds = $oldData['worker_id'] ?? [];
    $interviewIds = $oldData['interview_id'] ?? [];
    $workerNames = $oldData['worker_name'] ?? [];
    $nationalities = $oldData['nationality'] ?? [];
    $positions = $oldData['potition'] ?? [];
    $currentSalaries = $oldData['current_salary'] ?? [];
    $askingSalaries = $oldData['asking_sallary'] ?? [];

    // تحويل البيانات إلى شكل كائنات
    $workers = collect($workerIds)->map(function ($workerId, $index) use (
        $interviewIds, $workerNames, $nationalities, $positions, $currentSalaries, $askingSalaries
    ) {
        return [
            'worker_id' => $workerId ?? null,
            'interview_id' => $interviewIds[$index] ?? null,
            'worker_name' => $workerNames[$index] ?? null,
            'nationality' => $nationalities[$index] ?? null,
            'potition' => $positions[$index] ?? 'غير محدد',
            'current_salary' => $currentSalaries[$index] ?? 'null',
            'asking_sallary' => $askingSalaries[$index] ?? '0.00',
        ];
    })->values();

    return view('pages.interviews.edit', compact('workers'));
}
