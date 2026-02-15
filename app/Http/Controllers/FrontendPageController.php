<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateShippingAddressRequest;
use App\Models\PolicyPage;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\View;

class FrontendPageController extends Controller
{
    public function home(): ViewContract
    {
        return $this->renderPage('index-2');
    }

    public function shop(): ViewContract
    {
        return $this->renderPage('shop');
    }

    public function productDetails(): ViewContract
    {
        return $this->renderPage('product-details');
    }

    public function cart(): ViewContract
    {
        return $this->renderPage('cart');
    }

    public function checkout(): ViewContract
    {
        return $this->renderPage('checkout');
    }

    public function contact(): ViewContract
    {
        return $this->renderPage('contact');
    }

    public function termsConditions(): ViewContract
    {
        return $this->renderPolicyPage(PolicyPage::SLUG_TERMS);
    }

    public function faqs(): ViewContract
    {
        return $this->renderPolicyPage(PolicyPage::SLUG_FAQS);
    }

    public function privacyPolicy(): ViewContract
    {
        return $this->renderPolicyPage(PolicyPage::SLUG_PRIVACY);
    }

    public function myAccount(): ViewContract
    {
        return $this->renderPage('my-account');
    }

    public function wishlist(): ViewContract
    {
        return $this->renderPage('wishlist');
    }

    public function orders(): ViewContract
    {
        return $this->renderPage('orders');
    }

    public function orderDetails(): ViewContract
    {
        return $this->renderPage('order-details');
    }

    public function address(): ViewContract
    {
        return $this->renderPage('address');
    }

    public function addAddress(): ViewContract
    {
        return $this->renderPage('update-address');
    }

    public function updateAddress(): ViewContract
    {
        return $this->renderPage('update-address');
    }

    public function saveShippingAddress(UpdateShippingAddressRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('frontend.update-address')
            ->with('status', 'shipping-address-updated');
    }

    public function accountDetails(): ViewContract
    {
        return $this->renderPage('account-details');
    }

    public function show(string $page): ViewContract
    {
        if (!preg_match('/^[a-z0-9-]+$/i', $page)) {
            abort(404);
        }

        return $this->renderPage(strtolower($page));
    }

    private function renderPage(string $page): ViewContract
    {
        $view = 'frontend.pages.' . $page;

        if (!View::exists($view)) {
            abort(404);
        }

        return view($view);
    }

    private function renderPolicyPage(string $slug): ViewContract
    {
        $policyPage = PolicyPage::pageFor($slug);

        return view('frontend.pages.policy-content', [
            'policyPage' => $policyPage,
        ]);
    }
}
