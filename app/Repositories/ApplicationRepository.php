<?php
namespace App\Repositories;

use App\Models\Application;

class ApplicationRepository
{
    public function getAll($filters = [])
    {
        $query = Application::with(['beneficiary.user', 'program']);
        if (!empty($filters['status'])) $query->where('status', $filters['status']);
        if (!empty($filters['program_id'])) $query->where('program_id', $filters['program_id']);
        if (!empty($filters['beneficiary_id'])) $query->where('beneficiary_id', $filters['beneficiary_id']);
        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function findById($id) { return Application::with(['beneficiary.user', 'program'])->findOrFail($id); }
    public function getByBeneficiary($beneficiaryId) { return Application::where('beneficiary_id', $beneficiaryId)->get(); }
    public function getByProgram($programId) { return Application::where('program_id', $programId)->get(); }
    public function getByStatus($status) { return Application::where('status', $status)->get(); }
    public function getPendingCount() { return Application::whereIn('status', ['submitted', 'under_review'])->count(); }
    public function create($data) { return Application::create($data); }
    public function update($id, $data) { $a = Application::findOrFail($id); $a->update($data); return $a; }
}
