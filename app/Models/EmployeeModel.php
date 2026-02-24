<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table         = 'employees';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id', 'department_id', 'position_id',
        'nip', 'gender', 'phone', 'address', 'photo', 'salary'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nip'           => 'required|max_length[20]|is_unique[employees.nip,id,{id}]',
        'department_id' => 'required|integer',
        'position_id'   => 'required|integer',
        'gender'        => 'required|in_list[L,P]',
        'salary'        => 'required|decimal',
    ];

    protected $validationMessages = [
        'nip' => [
            'is_unique' => 'NIP sudah digunakan oleh pegawai lain.',
        ],
    ];

    /**
     * Get all employees with joined data
     */
    public function getAllWithRelations(string $search = '', int $departmentId = 0): array
    {
        $builder = $this->db->table('employees e')
            ->select('e.*, u.name, u.email, d.department_name, p.position_name')
            ->join('users u', 'u.id = e.user_id')
            ->join('departments d', 'd.id = e.department_id')
            ->join('positions p', 'p.id = e.position_id');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('u.name', $search)
                ->orLike('e.nip', $search)
                ->groupEnd();
        }

        if ($departmentId > 0) {
            $builder->where('e.department_id', $departmentId);
        }

        return $builder->orderBy('e.created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Get single employee with relations
     */
    public function getWithRelations(int $id): ?array
    {
        return $this->db->table('employees e')
            ->select('e.*, u.name, u.email, u.role, d.department_name, p.position_name')
            ->join('users u', 'u.id = e.user_id')
            ->join('departments d', 'd.id = e.department_id')
            ->join('positions p', 'p.id = e.position_id')
            ->where('e.id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Get employee by user_id
     */
    public function getByUserId(int $userId): ?array
    {
        return $this->db->table('employees e')
            ->select('e.*, u.name, u.email, d.department_name, p.position_name')
            ->join('users u', 'u.id = e.user_id')
            ->join('departments d', 'd.id = e.department_id')
            ->join('positions p', 'p.id = e.position_id')
            ->where('e.user_id', $userId)
            ->get()
            ->getRowArray();
    }
}
