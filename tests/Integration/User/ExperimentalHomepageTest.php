<?php
namespace Tests\Integration\User;

use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Legacy\Integration\BaseFixture\Forum\ModelsDriver;
use Tests\Legacy\Integration\BaseFixture\Server;

/**
 * The rebranded homepage is enabled by default, but every user can
 * choose otherwise on the experimental features page of their account.
 * Users who did not choose follow the default, which may change later.
 */
class ExperimentalHomepageTest extends TestCase {
    use Server\Laravel\Transactional;
    use Server\Http;

    #[Test]
    public function userAccountMenu_linksExperimentalFeatures(): void {
        $this->loginUser();
        $this->laravel->get('/User/Settings')
            ->assertOk()
            ->assertSee('Funkcje eksperymentalne')
            ->assertSee('/User/Experimental');
    }

    #[Test]
    public function experimentalFeatures_offerRebrandedHomepage(): void {
        $this->loginUser();
        $this->laravel->get('/User/Experimental')
            ->assertOk()
            ->assertSeeInOrder(['Funkcje eksperymentalne', 'Nowa strona główna']);
    }

    #[Test]
    public function experimentalFeatures_offerEnablingDisablingOrDefaultHomepage(): void {
        $this->loginUser();
        $this->laravel->get('/User/Experimental')
            ->assertOk()
            ->assertSeeInOrder([
                '<option value="enabled"', 'Włączona',
                '<option value="disabled"', 'Wyłączona',
                '<option value="default"', 'Domyślna',
            ], escape:false);
    }

    #[Test]
    public function experimentalFeatures_preselectDefault_forUserWhoDidNotChoose(): void {
        $this->loginUser();
        $this->laravel->get('/User/Experimental')
            ->assertOk()
            ->assertSee('<option value="default" selected="selected">', escape:false);
    }

    #[Test]
    public function experimentalFeatures_rememberChoice(): void {
        $this->loginUser();
        $this->httpSaveHomepage('disabled');
        $this->laravel->get('/User/Experimental')
            ->assertOk()
            ->assertSee('<option value="disabled" selected="selected">', escape:false);
    }

    #[Test]
    public function savingExperimentalFeatures_rejectsUnknownChoice(): void {
        $this->loginUser();
        $this->httpSaveHomepage('sometimes')->assertSessionHasErrors('modern_homepage');
    }

    #[Test]
    public function userWhoDidNotChoose_seesRebrandedHomepage_enabledByDefault(): void {
        $this->loginUser();
        $this->assertRebrandedHomepage(true);
    }

    #[Test]
    public function guest_seesRebrandedHomepage_enabledByDefault(): void {
        $this->assertRebrandedHomepage(true);
    }

    #[Test]
    public function userWhoDisabled_seesClassicHomepage(): void {
        $this->loginUser();
        $this->httpSaveHomepage('disabled')->assertRedirect();
        $this->assertRebrandedHomepage(false);
    }

    #[Test]
    public function userWhoEnabled_seesRebrandedHomepage(): void {
        $this->loginUser();
        $this->httpSaveHomepage('disabled');
        $this->httpSaveHomepage('enabled')->assertRedirect();
        $this->assertRebrandedHomepage(true);
    }

    #[Test]
    public function userWhoReturnedToDefault_seesRebrandedHomepage_enabledByDefault(): void {
        $this->loginUser();
        $this->httpSaveHomepage('disabled');
        $this->httpSaveHomepage('default')->assertRedirect();
        $this->assertRebrandedHomepage(true);
    }

    private function loginUser(): void {
        $this->server->loginById(new ModelsDriver()->newUserReturnId());
    }

    private function assertRebrandedHomepage(bool $expected): void {
        $html = $this->laravel->get('/')->assertOk()->getContent();
        $this->assertSame($expected, \str_contains($html, 'home-topic-list'));
    }

    private function httpSaveHomepage(string $choice): TestResponse {
        return $this->laravel
            ->withSession(['_token' => 'csrf-token'])
            ->post('/User/Experimental', ['modern_homepage' => $choice, '_token' => 'csrf-token']);
    }
}
