<?php

namespace App\Models\Payroll;

use App\Models\Device;
use App\Models\EmployeeSetting;
use App\Models\FuelAllowanceItem;
use App\Models\Request;
use App\Models\TripTicket;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'employee';

    protected $primaryKey = 'employeeid';

    public $incrementing = false;

    protected $appends = [
        'fullname',
        'profile_pic',
    ];

    protected $fillable = [
        'allow_bid',
        'birthdate',
        'birthplace',
        'blood_type',
        'created',
        'createdby',
        'employeeid',
        'firstname',
        'gender',
        'lastname',
        'maritalstatus',
        'middlename',
        'modified',
        'modifiedby',
        'nationality',
        'photoid',
        'photopath',
        'profilepic',
        'suffix',
    ];

    public $timestamps = false;

    public function setup()
    {
        return $this->hasOne(EmploymentSetup::class, 'employeeid', 'employeeid')
                    ->where('isServiceRec', 0)
                    ->orderByDesc('employment_code'); // latest employment_code
    }

    public function getFullnameAttribute()
    {
        $firstname = $this->firstname;
        $middlename = $this->middlename;
        $lastname = $this->lastname;
        $suffix = $this->suffix;

        return "{$lastname}, {$firstname} {$middlename} {$suffix}";
    }

    public function getProfilePicAttribute()
    {
        if (!$this->photopath) {
            return null;
        }

        $filename = basename(
            str_replace('\\', '/', $this->photopath),
            '.jpg'
        );

        return config('app.portal_url') . '/api/image/' . $filename;
    }
}