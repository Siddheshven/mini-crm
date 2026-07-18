<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssignmentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $project;
    public $employee;
    public $plainPassword;

    public function __construct(Project $project, User $employee, string $plainPassword)
    {
        $this->project       = $project;
        $this->employee      = $employee;
        $this->plainPassword = $plainPassword;
    }

    public function build()
    {
        return $this->subject('You have been assigned to: ' . $this->project->title)
                    ->view('emails.assignment');
    }
}
