<?php
namespace App\Repositories;

use App\Models\Beneficiary;

class BeneficiaryRepository
{
    public function getAll($filters = [])
    {
        $query = Beneficiary::with('user');
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->whereHas('user', fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }
        if (!empty($filters['barangay'])) $query->where('address_barangay', $filters['barangay']);
        if (!empty($filters['category'])) $query->where('beneficiary_category', $filters['category']);
        if (!empty($filters['status'])) $query->where('status', $filters['status']);
        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function findById($id) { return Beneficiary::with('user')->findOrFail($id); }
    public function findByUserId($userId) { return Beneficiary::where('user_id', $userId)->first(); }
    public function create($data) { return Beneficiary::create($data); }
    public function update($id, $data) { $b = Beneficiary::findOrFail($id); $b->update($data); return $b; }
    public function getByCategory($category) { return Beneficiary::where('beneficiary_category', $category)->get(); }
    public function getByBarangay($barangay) { return Beneficiary::where('address_barangay', $barangay)->get(); }
    public function getActiveCount() { return Beneficiary::where('status', 'active')->count(); }
    public function getPendingCount() { return Beneficiary::where('status', 'pending_verification')->count(); }
}
