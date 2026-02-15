<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePolicyPageRequest;
use App\Models\PolicyPage;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;

class PolicyPageController extends Controller
{
    public function editTerms(): ViewContract
    {
        return $this->editBySlug(PolicyPage::SLUG_TERMS);
    }

    public function updateTerms(UpdatePolicyPageRequest $request): RedirectResponse
    {
        return $this->updateBySlug($request, PolicyPage::SLUG_TERMS);
    }

    public function editFaqs(): ViewContract
    {
        return $this->editBySlug(PolicyPage::SLUG_FAQS);
    }

    public function updateFaqs(UpdatePolicyPageRequest $request): RedirectResponse
    {
        return $this->updateBySlug($request, PolicyPage::SLUG_FAQS);
    }

    public function editPrivacyPolicy(): ViewContract
    {
        return $this->editBySlug(PolicyPage::SLUG_PRIVACY);
    }

    public function updatePrivacyPolicy(UpdatePolicyPageRequest $request): RedirectResponse
    {
        return $this->updateBySlug($request, PolicyPage::SLUG_PRIVACY);
    }

    private function editBySlug(string $slug): ViewContract
    {
        $policyPage = PolicyPage::pageFor($slug);

        return view('admin.pages.policies.edit', [
            'policyPage' => $policyPage,
            'updateRoute' => $this->updateRouteName($slug),
        ]);
    }

    private function updateBySlug(UpdatePolicyPageRequest $request, string $slug): RedirectResponse
    {
        $policyPage = PolicyPage::pageFor($slug);
        $policyPage->update($request->validated());

        return redirect()
            ->route($this->editRouteName($slug))
            ->with('status', $policyPage->title . ' updated successfully.');
    }

    private function editRouteName(string $slug): string
    {
        return match ($slug) {
            PolicyPage::SLUG_TERMS => 'admin.policy.terms.edit',
            PolicyPage::SLUG_FAQS => 'admin.policy.faqs.edit',
            PolicyPage::SLUG_PRIVACY => 'admin.policy.privacy.edit',
            default => 'admin.index',
        };
    }

    private function updateRouteName(string $slug): string
    {
        return match ($slug) {
            PolicyPage::SLUG_TERMS => 'admin.policy.terms.update',
            PolicyPage::SLUG_FAQS => 'admin.policy.faqs.update',
            PolicyPage::SLUG_PRIVACY => 'admin.policy.privacy.update',
            default => 'admin.index',
        };
    }
}
