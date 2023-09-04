<?php

namespace App\Filament\Pages;

use App\Models\Lesson;
use App\Models\LessonRequest;
use App\Models\Tutee;
use App\Models\Tutor;
use App\Models\TutorTutee;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Calendar extends Page
{
    protected static ?string $navigationGroup = 'Tutoring';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.calendar';
}
