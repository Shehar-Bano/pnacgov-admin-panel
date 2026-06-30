<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Notifications\MarkedNotification;


class AssessmentTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_role', 'to_role', 'comment', 'certification_general_id', 'type', 'assessment_plan_id', 'user_id'
    ];

    public static function markTransfer(array $data): self
    {
        // dd($data);
        $transfer = self::create([
            'certification_general_id' => $data['certification_general_id'],
            'from_role' => auth()->user()->role_id,
            'to_role' => $data['to_role'], // must be role_id
            'comment' => $data['comment'],
            'user_id' => $data['user_id'],
            'type' => $data['type'] ?? 'mark',
            'assessment_plan_id' => $data['assessment_plan_id'],
        ]);

        // Get all users who have the role
        $receivers = UserAccount::where('role_id', $data['to_role'])->get();
        // dd($receivers);

        // foreach ($receivers as $receiver) {
        //     $receiver->notify(new MarkedNotification($transfer));
        // }

        return $transfer;
    }


    public function general()
    {
        return $this->belongsTo(CertificationGeneral::class);
    }
    public function fromRole()
    {
        return $this->belongsTo(Role::class, 'from_role');
    }

    public function toRole()
    {
        return $this->belongsTo(Role::class, 'to_role');
    }
}
