<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\EmployeeModel;
use Config\Services;

class Employee extends Controller
{
    protected $model;
    protected $cache;
    protected $ttl = 600; // 10 menit

    public function __construct()
    {
        $this->model = new EmployeeModel();
        $this->cache = Services::cache();
    }

    // GET /employee
    public function index()
    {
        $cacheKey = 'employee_list';

        if (!$employees = $this->cache->get($cacheKey)) {
            $employees = $this->model->findAll();
            $this->cache->save($cacheKey, $employees, $this->ttl);
            $source = 'database';
        } else {
            $source = 'cache';
        }

        return $this->response->setJSON([
            'source' => $source,
            'data' => $employees,
        ]);
    }

    // GET /employee/(:num)
    public function show($id = null)
    {
        $cacheKey = "employee_show_{$id}";

        if (!$employee = $this->cache->get($cacheKey)) {
            $employee = $this->model->find($id);
            $this->cache->save($cacheKey, $employee, $this->ttl);
            $source = 'database';
        } else {
            $source = 'cache';
        }

        return $this->response->setJSON([
            'source' => $source,
            'data' => $employee,
        ]);
    }

    // POST /employee
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data || empty($data['name'])) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid data']);
        }

        $this->model->insert($data);
        $this->invalidateCache();

        return $this->response->setJSON(['message' => 'Created successfully']);
    }

    // PUT /employee/(:num)
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$id || !$data) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid data']);
        }

        $this->model->update($id, $data);
        $this->invalidateCache($id);

        return $this->response->setJSON(['message' => 'Updated successfully']);
    }

    // DELETE /employee/(:num)
    public function delete($id = null)
    {
        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid ID']);
        }

        $this->model->delete($id);
        $this->invalidateCache($id);

        return $this->response->setJSON(['message' => 'Deleted successfully']);
    }

    // Utility untuk hapus cache list dan detail
    private function invalidateCache($id = null)
    {
        $this->cache->delete('employee_list');

        if ($id) {
            $this->cache->delete("employee_show_{$id}");
        }
    }

    // GET /employee/clear-cache
    public function clearCache()
    {
        $this->cache->delete('employee_list');
        return $this->response->setJSON(['message' => '🗑️ Cache cleared']);
    }
}
