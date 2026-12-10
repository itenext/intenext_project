<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\WorkshopPackage;
use App\Models\WorkshopTopic;
use App\Support\Money;
use Illuminate\Contracts\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $certification = Course::ofType('certification')->published();
        $training = Course::ofType('training')->published();

        $certFrom = (clone $certification)->whereNotNull('fee')->min('fee');
        $trainingFrom = (clone $training)->whereNotNull('fee')->min('fee');
        $workshopFrom = WorkshopPackage::active()->whereNotNull('starting_fee')->min('starting_fee');

        $categories = [
            [
                'icon' => 'award',
                'tag' => 'Online · For students',
                'title' => 'Certification Programs',
                'text' => 'Self-paced online programs for individual students. Register, pay online, study the material, pass the assessment and download your certificate.',
                'points' => ['Pay online for each program', 'Learning material and an assessment', 'Certificate with a unique ID and QR code'],
                'stat' => (clone $certification)->count() . ' programs',
                'price' => $certFrom !== null ? 'From ' . Money::inr($certFrom) : 'Fees on each program',
                'cta' => 'View certification programs',
                'url' => route('courses.certification.index'),
            ],
            [
                'icon' => 'graduation-cap',
                'tag' => 'Classroom · At our training center',
                'title' => 'Professional Training Courses',
                'text' => 'Offline classroom training at our physical training center. Apply for a course and our team will contact you to confirm your batch.',
                'points' => ['No online payment needed to apply', 'Our team contacts you', 'Confirmed batches with fixed timings'],
                'stat' => (clone $training)->count() . ' courses',
                'price' => $trainingFrom !== null ? 'From ' . Money::inr($trainingFrom) : 'Fees on request',
                'cta' => 'Explore training courses',
                'url' => route('courses.training.index'),
            ],
            [
                'icon' => 'building-2',
                'tag' => 'For colleges and universities',
                'title' => 'College Workshops & Bootcamps',
                'text' => 'Technical workshops and bootcamps delivered at government and private colleges, engineering colleges and universities.',
                'points' => ['Awareness sessions to 5-day bootcamps', 'Send an enquiry, receive a quotation', 'Topics from AI to career guidance'],
                'stat' => WorkshopTopic::active()->count() . ' topics',
                'price' => $workshopFrom !== null ? 'Starting at ' . Money::inr($workshopFrom) : 'Quotation on enquiry',
                'cta' => 'Explore workshops',
                'url' => route('courses.workshops'),
            ],
        ];

        return view('courses.index', compact('categories'));
    }

    public function certificationIndex(): View
    {
        return view('courses.certification.index', [
            'courses' => Course::ofType('certification')->published()->ordered()->get(),
        ]);
    }

    public function certificationShow(string $slug): View
    {
        $course = Course::ofType('certification')->published()->where('slug', $slug)->firstOrFail();

        $related = Course::ofType('certification')->published()
            ->where('id', '!=', $course->id)->ordered()->limit(3)->get();

        return view('courses.certification.show', compact('course', 'related'));
    }

    public function trainingIndex(): View
    {
        return view('courses.training.index', [
            'courses' => Course::ofType('training')->published()->ordered()->get(),
        ]);
    }

    public function trainingShow(string $slug): View
    {
        $course = Course::ofType('training')->published()->where('slug', $slug)->firstOrFail();

        $related = Course::ofType('training')->published()
            ->where('id', '!=', $course->id)->ordered()->limit(3)->get();

        return view('courses.training.show', compact('course', 'related'));
    }

    public function workshops(): View
    {
        return view('courses.workshops', [
            'topics' => WorkshopTopic::active()->ordered()->get(),
            'packages' => WorkshopPackage::active()->ordered()->get(),
        ]);
    }
}
