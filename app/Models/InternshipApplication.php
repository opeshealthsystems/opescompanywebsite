<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternshipApplication extends Model
{
    protected $fillable = [
        'full_name', 'email', 'phone', 'city', 'country', 'profession', 'stage',
        'institution', 'licence_number', 'preferred_start_date', 'motivation',
        'cv_path', 'consent', 'locale', 'status', 'admin_notes', 'ip_address',
    ];

    protected $casts = [
        'preferred_start_date' => 'date',
        'consent'              => 'boolean',
    ];

    public static array $professions = [
        'doctor' => ['en' => 'Doctor', 'fr' => 'Médecin'],
        'nurse'  => ['en' => 'Nurse', 'fr' => 'Infirmier / Infirmière'],
    ];

    public static array $stages = [
        'student'   => ['en' => 'In training', 'fr' => 'En formation'],
        'qualified' => ['en' => 'Qualified', 'fr' => 'Diplômé(e)'],
    ];

    public static array $statusLabels = [
        'new'         => ['en' => 'New', 'fr' => 'Nouvelle'],
        'shortlisted' => ['en' => 'Shortlisted', 'fr' => 'Présélectionnée'],
        'accepted'    => ['en' => 'Accepted', 'fr' => 'Acceptée'],
        'rejected'    => ['en' => 'Not selected', 'fr' => 'Non retenue'],
    ];

    /** Option key => English label, for the admin panel. */
    public static function english(array $options): array
    {
        return array_map(fn (array $labels) => $labels['en'], $options);
    }
}
