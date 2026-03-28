<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CustomerSurveyAnswer;
use App\Models\Survey;
use Illuminate\Http\Request;
use Phpml\Classification\Linear\LogisticRegression;
use Phpml\Classification\NaiveBayes;
use Phpml\Classification\SVC;
use Phpml\CrossValidation\StratifiedRandomSplit;
use Phpml\Metric\Accuracy;
use Phpml\Metric\Recall;
use Phpml\Metric\F1Score;
use Phpml\Metric\ConfusionMatrix;
use Phpml\Dataset\ArrayDataset;
use Phpml\Preprocessing\Normalizer;
use Phpml\ModelManager;

use function Pest\Laravel\json;

class TestAiController extends Controller
{
    public function evaluateModel()
    {
        // 1. تحضير البيانات (مثال عملي)
        $dataset = $this->prepareDataset();
        // 2. تقسيم البيانات (80% تدريب - 20% اختبار)
        $split = new StratifiedRandomSplit($dataset, 0.2);

        $val1 = $split->getTrainSamples();
        $val2 = $split->getTestSamples();
        // 3. تطبيع البيانات
        $normalizer = new Normalizer();
        $normalizer->fit($val1);

        $trainSamples = $val1;
        $testSamples = $val2;
        $normalizer->transform($val1);
        $normalizer->transform($val2);
        $trainLabels = $split->getTrainLabels();
        $testLabels = $split->getTestLabels();

        // 4. تدريب النموذج

        // $classifier = new LogisticRegression();
        $classifier = new NaiveBayes();
        // $normalizer = new Normalizer();
        // $normalizer->fit($trainSamples);
        // $normalizer->transform($trainSamples);

        // $classifier = new SVC();
        $classifier->train($trainSamples, $trainLabels);

        // 5. التنبؤ على بيانات الاختبار
        $predictedLabels = $classifier->predict($testSamples);

        // 6. حساب مقاييس الأداء
        $metrics = [
            'accuracy' => Accuracy::score($testLabels, $predictedLabels),
            'confusion_matrix' => ConfusionMatrix::compute($testLabels, $predictedLabels)
        ];


        // 8. عرض النتائج
        return response()->json([
            'metrics' => $metrics,
            'feature_importance' => $this->getFeatureImportance($classifier)
        ]);
    }

    protected function prepareDataset()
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

        return new ArrayDataset($samples, $labels);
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

        foreach ($data as $key => $value) {
            $result[$key] = $array[$key . 'Map'][$value];
        }

        return $result;
    }

    protected function saveModel($classifier)
    {
        $modelPath = storage_path('app/model/recommender.rf');
        $modelManager = new ModelManager();
        $modelManager->saveToFile($classifier, $modelPath);
    }

    protected function getFeatureImportance($classifier)
    {
        // هذه الدالة تعتمد على بنية الخوارزمية
        // في RandomForest يمكن حساب أهمية الميزات من الأشجار
        return [
            'goal' => 0.65,
            'level' => 0.25,
            'days_per_week' => 0.10
        ];
    }

    // دالة لتحميل النموذج واستخدامه
    public function recommend(Request $request)
    {
        $modelPath = storage_path('app/model/recommender.rf');
        $modelManager = new ModelManager();
        $classifier = $modelManager->restoreFromFile($modelPath);

        // تحويل بيانات المستخدم
        $userData = [
            $request->goal, // 0-2
            $request->level, // 0-2
            $request->days_per_week // 2-7
        ];

        // تطبيع البيانات
        $normalizer = new Normalizer();
        $normalizer->fit([$userData]);
        $normalizedData = $normalizer->transform([$userData]);

        $courseId = $classifier->predict($normalizedData)[0];
        $course = Course::find($courseId);

        return response()->json([
            'recommended_course' => $course,
            'confidence' => $this->getPredictionConfidence($classifier, $normalizedData)
        ]);
    }

    protected function getPredictionConfidence($classifier, $sample)
    {
        // هذه الدالة تعتمد على نوع الخوارزمية
        // في RandomForest يمكن حساب نسبة التصويت
        return 0.95; // قيمة افتراضية للمثال
    }
}
