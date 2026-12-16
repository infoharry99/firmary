<?php

namespace Database\Seeders;

use App\Models\Insight;
use Illuminate\Database\Seeder;

class InsightSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'five-administrative-workflows-accountancy-practices-should-review',
                'category' => 'Workflow Optimisation',
                'title' => 'Five Administrative Workflows Accountancy Practices Should Review',
                'excerpt' => 'A structured look at onboarding, document chasing, engagement letters, client updates, and task handoffs.',
                'published_at' => '2026-10-14',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => '1. Client Onboarding',
                        'body' => 'When a new client signs on, practices often re-key the same entity details across proposal tools, AML checks, practice management software, and billing. Reviewing each handover step reveals where structured intake reduces duplication.',
                    ],
                    [
                        'heading' => '2. Document Chasing',
                        'body' => 'Repeatedly following up for VAT records, bank statements, and year-end accounts paperwork is one of the most frequent sources of administrative interruption.',
                    ],
                    [
                        'heading' => '3. Engagement Letters',
                        'body' => 'Preparing, issuing, and tracking annual engagement letter renewals manually creates avoidable bottlenecks around seasonal deadlines.',
                    ],
                    [
                        'heading' => '4. Client Communication & 5. Internal Task Management',
                        'body' => 'Routine status updates and ad-hoc internal task assignments between partners and managers often rely on fragmented emails. Mapping these five workflows in a structured audit clarifies which improvements are genuinely worth pursuing.',
                    ],
                ],
            ],
            [
                'slug' => 'how-manual-document-chasing-affects-practice-productivity',
                'category' => 'Administrative Efficiency',
                'title' => 'How Manual Document Chasing Affects Practice Productivity',
                'excerpt' => 'Why repeated follow-ups for VAT and year-end records interrupt fee-earning schedules across small and mid-sized teams.',
                'published_at' => '2026-10-08',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => 'The Hidden Cost of Recurring Reminders',
                        'body' => 'Most accountancy teams underestimate how many hours each month go into checking which clients have uploaded bank statements, VAT receipts, or payroll inputs.',
                    ],
                    [
                        'heading' => 'Separating Reminders From Exceptions',
                        'body' => 'When routine follow-ups are structured and predictable, senior staff only need to step in for genuine client exceptions rather than every standard monthly or quarterly cycle.',
                    ],
                ],
            ],
            [
                'slug' => 'understanding-automation-opportunities-in-accounting-firms',
                'category' => 'Accountancy Automation',
                'title' => 'Understanding Automation Opportunities in Accounting Firms',
                'excerpt' => 'Separating practical workflow automation from unnecessary complexity when evaluating practice tools.',
                'published_at' => '2026-10-01',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => 'Start With Repetitive Rules, Not Software Hype',
                        'body' => 'The highest-leverage automation opportunities in UK practices rarely require replacing core accounting software. They connect existing steps—such as intake forms, AML checks, and task creation.',
                    ],
                    [
                        'heading' => 'Evaluating Tool Fit and Build Complexity',
                        'body' => 'Before commissioning any build, partners should weigh estimated monthly hours saved against maintenance overhead and team adoption.',
                    ],
                ],
            ],
            [
                'slug' => 'why-workflow-assessment-should-come-before-automation',
                'category' => 'Practice Management',
                'title' => 'Why Workflow Assessment Should Come Before Automation',
                'excerpt' => 'How mapping current processes prevents investing in tools that do not match how your team actually operates.',
                'published_at' => '2026-09-24',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => 'Diagnose Before You Prescribe',
                        'body' => 'Automating an inconsistent or undocumented process simply moves friction elsewhere. A 90-minute structured workflow interview surfaces handoff gaps before any build begins.',
                    ],
                    [
                        'heading' => 'Written Evidence for Partner Decisions',
                        'body' => 'Having a concise written report lets managing partners and operations leads review priorities objectively without sales pressure.',
                    ],
                ],
            ],
            [
                'slug' => 'how-to-prioritise-automation-projects',
                'category' => 'Business Productivity',
                'title' => 'How to Prioritise Automation Projects',
                'excerpt' => 'Evaluating time-saving potential, build complexity, tool fit, and approximate build time before committing.',
                'published_at' => '2026-09-16',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => 'Focus on the Top Three Opportunities',
                        'body' => 'Attempting to automate ten workflows at once overwhelms practice staff. Ranking the top three opportunities by monthly hours saved and build simplicity creates momentum without disruption.',
                    ],
                    [
                        'heading' => 'Clear Build-Time Expectations',
                        'body' => 'Understanding whether an improvement takes days or weeks helps practices schedule rollouts outside peak self-assessment or VAT deadlines.',
                    ],
                ],
            ],
            [
                'slug' => 'improving-client-onboarding-processes',
                'category' => 'Client Onboarding',
                'title' => 'Improving Client Onboarding Processes',
                'excerpt' => 'Reducing manual re-keying between engagement letters, AML checks, and practice management records.',
                'published_at' => '2026-09-09',
                'is_published' => true,
                'sections' => [
                    [
                        'heading' => 'Eliminating Duplicate Data Entry',
                        'body' => 'New client onboarding touches proposals, AML verification, Companies House details, and practice management setup. A single structured intake reduces errors and speeds up time-to-first-bill.',
                    ],
                    [
                        'heading' => 'Consistent Client Experience',
                        'body' => 'Standardising onboarding steps ensures every new client receives timely welcome communications and clear document checklists.',
                    ],
                ],
            ],
        ];

        foreach ($articles as $article) {
            Insight::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
