<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyResponse;
use App\Models\Course;
use App\Models\CustomerSurveyAnswer;
use App\Models\DietPlan;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Phpml\Classification\KNearestNeighbors;
use Phpml\Classification\Linear\LogisticRegression;
use Phpml\Classification\NaiveBayes;
use Phpml\ModelManager;
use Phpml\Preprocessing\Normalizer;

class SurveyController extends Controller
{
    protected $array;
    public function index()
    {
        $questions =  Survey::orderBy('id')->get();
        return view('main.poll', compact('questions'));
    }

    public function submit(Request $request)
    {
        $data = $request->except('_token');

        $response = CustomerSurveyAnswer::updateOrCreate([
            'cus_id' => Auth::id(),
        ], [
            'cus_id' => Auth::id(),
            'survey' => json_encode($data),
            'course_id' => null,
        ]);

        $features = $this->prepareFeatures($data, true);
        $recommendations = $this->getRecommendations($features);

        // dd($recommendations['courses']->keywords);
        return view('main.poll', [
            'course' => $recommendations['courses']
        ]);
    }

    protected function prepareFeatures($data, $ini = null)
    {
        $questions = Survey::orderBy('id')->get();
        $array = [];
        foreach ($questions as $qs) {
            $i = 0;
            foreach ($qs->Choices() as $choice) {
                $array[$qs->name . 'Map'][$choice] = $i;
                $i++;
            }
        }


        if ($ini) {
            $this->array = $array;
        }

        foreach ($data as $key => $value) {
            $result[$key] = $array[$key . 'Map'][$value];
        }

        return $result;
    }

    protected function getRecommendations(array $features)
    {
        $modelManager = new ModelManager();
        $modelPath = public_path('ml/recommendation_model.ml');

        if (file_exists($modelPath)) {
            $classifier = $modelManager->restoreFromFile($modelPath);
        } else {
            $classifier = $this->trainModel();
        }

        $questions = Survey::orderBy('id')->pluck('name')->toArray();
        $userSample = [];
        foreach ($questions as $key => $value) {
            $userSample[] = $features[$value];
        }
        $courseIds = $classifier->predict([$userSample]);
        $courses = Course::InRandomOrder()->whereIn('id', $courseIds)->first();

        return [
            'courses' => $courses,
        ];
    }

    protected function trainModel()
    {
        $responses = CustomerSurveyAnswer::get();
        $courses = Course::all();

        $samples = [];
        $labels = [];

        $questions = Survey::orderBy('id')->pluck('name')->toArray();
        foreach ($responses as $response) {
            if ($response->course_id) {
                $survey = json_decode($response->survey, true);
                $features = $this->prepareFeatures($survey);
                $sample = [];
                foreach ($questions as $key => $value) {
                    $sample[] = $features[$value];
                }
                $samples[] = $sample;
                $labels[] = $response->course_id;
            }
        }

        // if (count($samples) < 10) {
        //     $samples = [];
        //     $labels = [];
        //     $data = $this->array;

        //     foreach ($courses as $course) {
        //         $courseKeys = json_decode($course->keywords) ?? [];
        //         $sample = [];
        //         foreach ($data as $key => $value) {
        //             foreach ($value as $k => $v) {
        //                 if (in_array($k, $courseKeys)) {
        //                     $sample[] = $v;
        //                 }
        //                 else $sample[] = 0;
        //             }
        //         }
        //         $samples[] = $sample;
        //         $labels[] = $course->id;
        //     }
        // }

        $normalizer = new Normalizer();
        $normalizer->fit($samples);
        $normalizer->transform($samples);

        $classifier = new LogisticRegression();
        $classifier->train($samples, $labels);

        $modelManager = new ModelManager();
        $modelPath = public_path('ml/recommendation_model.ml');

        if (!is_writable(dirname($modelPath))) {
            throw new \Exception("المجلد غير قابل للكتابة: " . dirname($modelPath));
        }

        $modelManager->saveToFile($classifier, $modelPath);

        return $classifier;
    }
}
