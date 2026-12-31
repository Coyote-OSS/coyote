<?php
namespace Coyote\Http\Controllers\User;

use Coyote\Domain\Homepage\ModernHomepage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExperimentalController extends BaseController {
    public function index(): View {
        $this->breadcrumb->push('Funkcje eksperymentalne', route('user.experimental'));
        $choices = [];
        foreach (ModernHomepage::cases() as $choice) {
            $choices[$choice->value] = $choice->label();
        }
        return $this->view('user.experimental', [
            'modernHomepageChoices' => $choices,
            'modernHomepage'        => ModernHomepage::fromSetting($this->getSetting('homepage.modern'))->value,
        ]);
    }

    public function save(Request $request): RedirectResponse {
        $request->validate([
            'modern_homepage' => ['required', Rule::enum(ModernHomepage::class)],
        ]);
        $this->setSetting('homepage.modern', ModernHomepage::from($request->get('modern_homepage'))->value);
        return back()->with('success', 'Zmiany zostały zapisane.');
    }
}
