<?php

namespace App\Repositories;

use App\Constants\Constants;
use App\Dto\CompanyDto;
use App\Dto\DefaultValueDto;
use App\Dto\EmployeeDto;
use App\Dto\UserDto;
use App\Models\DefaultValue;
use App\Models\User;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'users/';
    private $_model = null;
    private $_companyModel = null;
    private $_defaultModel = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct()
    {
        $this->_model = new User();
        $this->_companyModel = new Company();
        $this->_defaultModel = new DefaultValue();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->get_all($this->_model);
    }

    public function get_all_users()
    {
        return $this->_model->whereHas('roles', function ($q) {
            $q->where('name', '!=', 'admin');
        })->get();
    }

    public function get_with_role($role, $relation = null)
    {
        if ($relation == null) {
            return $this->_model->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            })->get();
        } else {
            return $this->_model->with($relation)->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            })->get();
        }
    }

    public function all_employees($relation = null)
    {
        $company = auth()->user()->company->id;
        return $this->get_by_column($this->_model, ['company_id' => $company], $relation);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserDto $data)
    {
        $dataArray = $data->toArray();
        // dd($data,$dataArray);
        $role = $dataArray['type'];

        $roleName = Role::where('name', $role)->pluck('name')->first();
        if (is_null($roleName)) {
            throw new NotFoundHttpException('The specified role does not exist.');
        }

        unset($dataArray['type']);

        $user = $this->add($this->_model, $dataArray);
        $user->assignRole($roleName);

        if (isset($dataArray['image'])) {
            $profileUpload = $this->uploadFile($dataArray['image'], $this->_imgPath);
            $profileUpload['type'] = Constants::PROFILETYPE;
            $user->file()->create($profileUpload);
        }

        return $user;
    }

    public function employee_store($data)
    {
        $data['type'] = Constants::EMPLOYEE;
        $data['company_id'] = auth()->user()->company->id;
        return $this->store(UserDto::fromRequest($data));
    }

    // public function employee_update($id, EmployeeDto $data)
    // {
    //     $dataArray = $data->toArray();

    //     $dataResult = $this->get_by_id($this->_model, $id);

    //     if (is_null($dataResult)) {
    //         throw new NotFoundHttpException('Company record not found');
    //     }

    //     return $dataResult->update($dataArray);
    // }
    public function employee_update($id, EmployeeDto $data)
    {
        $dataArray = $data->toArray();
        $dataResult = $this->get_by_id($this->_model, $id);

        if (is_null($dataResult)) {
            throw new NotFoundHttpException('Employee record not found');
        }
        if (isset($dataArray['image'])) {
            $profileUpload = $this->uploadFile($dataArray['image'], $this->_imgPath);
            $profileUpload['type'] = Constants::PROFILETYPE;

            $existingFile = $dataResult->file()->where('type', Constants::PROFILETYPE)->first();

            if ($existingFile) {
                $existingFile->delete();
            }

            $dataResult->file()->create($profileUpload);
        }

        $dataResult->update($dataArray);

        return $dataResult;
    }


    public function company_store($data)
    {
        $data['type'] = Constants::COMPANY;
        $user = $this->store(UserDto::fromRequest($data));

        $companyData = CompanyDto::fromRequest($data);
        $companyArr = $companyData->toArray();
        $company = $user->company()->create($companyArr);

        if (isset($companyArr['company_logo'])) {
            $companyLogo = $this->uploadFile($companyArr['company_logo'], $this->_imgPath);
            $companyLogo['type'] = Constants::PROFILETYPE;
            $company->file()->create($companyLogo);
        }

        if (isset($companyArr['stamp_sign'])) {
            $companyStamp = $this->uploadFile($companyArr['stamp_sign'], $this->_imgPath);
            $companyStamp['type'] = Constants::STAMP;
            $company->file()->create($companyStamp);
        }

        return $company;
    }

    public function company_update($id, CompanyDto $data)
    {
        $dataArray = $data->toArray();

        $dataResult = $this->get_by_id($this->_model, $id);

        if (is_null($dataResult)) {
            throw new NotFoundHttpException('Company record not found');
        }

        $dataResult->company()->update($dataArray);
        return $dataResult;
    }

    /**
     * Display the specified resource.
     */
    public function show($id, $relation = null)
    {
        return $this->get_by_id($this->_model, $id, $relation);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, UserDto $data)
    {
        $dataArray = $data->toArray();
        // dd($dataArray);
        if (isset($dataArray['password'])) {
            $dataArray['password'] = Hash::make($dataArray['password']);
        }

        $dataResult = $this->get_by_id($this->_model, $id);

        if (isset($dataArray['image'])) {
            $existingImage = $dataResult->file()->first();

            if ($existingImage) {
                $this->deleteFile($existingImage->path);
                $existingImage->delete();
            }

            $profileUpload = $this->uploadFile($dataArray['image'], $this->_imgPath);
            $profileUpload['type'] = Constants::PROFILETYPE;
            $dataResult->file()->create($profileUpload);
        }

        $dataResult->update($dataArray);
        $dataResult->company()->update(['name' => $dataArray['name'],'address'=>$dataArray['address'],'domain'=>$dataArray['domain'],'address_number'=>$dataArray['address_number'],'tag_line'=>$dataArray['about']]);
        return $dataResult;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        return $this->delete($this->_model, $id);
    }

    public function validateEmail($email)
    {
        $data = $this->get_by_column_single($this->_model, ['email' => $email]);

        if ($data == null) {
            return false;
        } else {
            return true;
        }
    }

    public function start_value(DefaultValueDto $data)
    {
        $dataArray = $data->toArray();

        $existingRecord = $this->_defaultModel->firstOrNew(['user_id' => $dataArray['user_id']]);
        $existingRecord->fill(array_filter($dataArray, function ($value) {
            return !is_null($value);
        }));
        $existingRecord->save();

        return $existingRecord;
    }
}
