<?php

namespace Tests\Feature;

use App\User;
use Tests\TestCase;

class OneclickCencosudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(new User(['name' => 'tester', 'email' => 'tester@example.test']));
    }

    public function testHomeMenuListsCencosudProduct()
    {
        $this->get('/home')
            ->assertOk()
            ->assertSee('Oneclick Mall - Prueba Cencosud')
            ->assertSee(url('oneclick/cencosud'), false);
    }

    public function testHomeMenuHidesCencosudInProductionWithoutCredentials()
    {
        $this->app['env'] = 'production';
        config([
            'services.transbank.oneclick_mall_cencosud_cc' => null,
            'services.transbank.oneclick_mall_cencosud_api_key' => null,
        ]);

        $this->get('/home')
            ->assertOk()
            ->assertDontSee('Oneclick Mall - Prueba Cencosud');
    }

    public function testHomeMenuShowsCencosudInProductionWithCredentials()
    {
        $this->app['env'] = 'production';
        config([
            'services.transbank.oneclick_mall_cencosud_cc' => '597000000001',
            'services.transbank.oneclick_mall_cencosud_api_key' => 'test-key',
        ]);

        $this->get('/home')
            ->assertOk()
            ->assertSee('Oneclick Mall - Prueba Cencosud');
    }

    public function testIndexPointsToCencosudOperations()
    {
        $this->get('/oneclick/cencosud')
            ->assertOk()
            ->assertSee('Oneclick Mall - Prueba Cencosud')
            ->assertSee(url('/oneclick/cencosud/startInscription'), false)
            ->assertSee(url('/oneclick/cencosud/mall/authorizeTransaction'), false)
            ->assertSee(url('/oneclick/cencosud/mall/transactionStatus'), false)
            ->assertSee(url('/oneclick/cencosud/mall/refund'), false)
            ->assertSee(url('/oneclick/cencosud/inscription'), false);
    }

    public function testStartInscriptionFormUsesCencosudUrls()
    {
        $this->get('/oneclick/cencosud/startInscription')
            ->assertOk()
            ->assertSee('Oneclick Mall - Prueba Cencosud: inscripción')
            ->assertSee(url('/oneclick/cencosud/startInscription'), false)
            ->assertSee(url('/oneclick/cencosud/responseUrl'), false);
    }

    public function testAuthorizeFormPostsToCencosud()
    {
        $this->get('/oneclick/cencosud/mall/authorizeTransaction')
            ->assertOk()
            ->assertSee('Autorizar pago Oneclick Mall - Prueba Cencosud')
            ->assertSee(url('/oneclick/cencosud/mall/authorizeTransaction'), false);
    }

    public function testAuthorizeFormUsesCencosudChildCommerceCodeInProduction()
    {
        $this->app['env'] = 'production';
        config([
            'services.transbank.oneclick_mall_cencosud_cc' => '597000000001',
            'services.transbank.oneclick_mall_cencosud_api_key' => 'test-key',
            'services.transbank.oneclick_mall_cencosud_child_cc' => '597000000002',
            'services.transbank.oneclick_mall_child_cc' => '597000000099',
        ]);

        $this->get('/oneclick/cencosud/mall/authorizeTransaction')
            ->assertOk()
            ->assertSee('value="597000000002"', false)
            ->assertDontSee('597000000099');
    }

    public function testResponseUrlIsExemptFromCsrf()
    {
        $this->assertContains('/oneclick/cencosud/responseUrl', (new \ReflectionClass(\App\Http\Middleware\VerifyCsrfToken::class))->getDefaultProperties()['except']);
    }

    public function testOneclickMallKeepsItsOwnUrls()
    {
        $this->get('/oneclick/mall/authorizeTransaction')
            ->assertOk()
            ->assertSee('Autorizar pago Oneclick Mall')
            ->assertDontSee('Cencosud')
            ->assertSee(url('/oneclick/mall/authorizeTransaction'), false);

        $this->get('/oneclick/startInscription')
            ->assertOk()
            ->assertSee(url('/oneclick/responseUrl'), false)
            ->assertDontSee('Cencosud');
    }
}
