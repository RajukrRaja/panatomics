<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicBlogController extends Controller
{
    private function articles(): array { return ['map-your-workflow' => ['title' => 'Map your current workflow', 'intro' => 'Identify the people, tools, handovers and recurring delays in one everyday process.', 'category' => 'operations', 'tag' => 'workflow', 'body' => [['Start with one process', 'Choose a recurring workflow such as receiving an enquiry or delivering a project. Write down the start and finish.'], ['Map ownership', 'Record who performs each step, what information they need and where they hand work over.'], ['Find friction', 'Identify repeated manual entry, waiting time and unclear approvals. Choose one practical improvement to test.']]], 'clarify-ownership' => ['title' => 'Clarify ownership', 'intro' => 'Ask who owns each next step, who needs to know and how completion is confirmed.', 'category' => 'operations', 'tag' => 'teams', 'body' => [['Name the owner', 'Assign one accountable owner for each action. Separate ownership from people who only need updates.'], ['Define completion', 'Agree on what a completed task looks like before work begins.'], ['Make handovers clear', 'Keep the next action, important context and deadline together.']]], 'choose-success-signals' => ['title' => 'Choose useful success signals', 'intro' => 'Agree on observable improvements before selecting tools or setting targets.', 'category' => 'growth', 'tag' => 'measurement', 'body' => [['Establish a baseline', 'Record the current state of a process using an understandable measure.'], ['Choose a useful indicator', 'Select a measure related to the actual problem, such as outstanding actions or repeated status requests.'], ['Review and improve', 'Check whether changes are helping and adjust based on evidence.']]]]; }
    private function listing(array $articles, string $title): View { return view('public.blog', compact('articles', 'title')); }
    public function index(): View { return $this->listing($this->articles(), 'Resources & insights'); }
    public function category(string $category): View { return $this->listing(array_filter($this->articles(), fn ($item) => $item['category'] === $category), 'Resources: '.str_replace('-', ' ', $category)); }
    public function tag(string $tag): View { return $this->listing(array_filter($this->articles(), fn ($item) => $item['tag'] === $tag), 'Resources: '.str_replace('-', ' ', $tag)); }
    public function show(string $slug): View
    {
        $article = $this->articles()[$slug] ?? null;
        abort_unless($article, 404);
        return view('public.article', ['title' => $article['title'], 'article' => $article]);
    }
}
