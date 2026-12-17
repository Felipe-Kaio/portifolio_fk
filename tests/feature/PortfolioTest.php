<?php

namespace Tests\Feature;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PortfolioTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHomePageLoadsWithRealProfileAndNoLinkedIn(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('Felipe Kaio');
        $result->assertSee('São Gonçalo do Amarante');
        $result->assertSee('Projeto Salida');
        $result->assertSee('SIGO');
        $result->assertSee('MEU CURRÍCULO');
        $result->assertDontSee('linkedin.com');
        $result->assertDontSee('LinkedIn');
    }

    public function testProjectDetailPageLoads(): void
    {
        $result = $this->get('projeto/projeto-salida');

        $result->assertOK();
        $result->assertSee('Projeto Salida');
        $result->assertSee('EEEP Walter Ramos de Araújo');
    }

    public function testUnknownProjectReturns404(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('projeto/slug-que-nao-existe');
    }

    public function testResumePageLoadsWithRealCvData(): void
    {
        $result = $this->get('curriculo');

        $result->assertOK();
        $result->assertSee('Felipe Kaio Barros Forte');
        $result->assertSee('Engenharia de Software');
        $result->assertSee('UniAteneu');
        $result->assertSee('EEEP Walter Ramos de Araújo');
        $result->assertSee('(85) 99259-1642');
        $result->assertDontSee('LinkedIn');
    }

    public function testContactEndpointValidatesInvalidPayload(): void
    {
        $result = $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept'           => 'application/json',
        ])->post('contato', [
            csrf_token() => csrf_hash(),
            'name'       => 'A',
            'email'      => 'invalido',
            'subject'    => 'Oi',
            'message'    => 'curta',
        ]);

        $result->assertStatus(422);
        $json = json_decode($result->getJSON(), true);
        $this->assertFalse($json['ok']);
        $this->assertArrayHasKey('email', $json['errors']);
    }

    public function testContactEndpointAcceptsValidPayload(): void
    {
        $result = $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept'           => 'application/json',
        ])->post('contato', [
            csrf_token() => csrf_hash(),
            'name'       => 'Recrutador Teste',
            'email'      => 'recrutador@empresa.com',
            'subject'    => 'Proposta de projeto Full-Stack',
            'message'    => 'Olá Felipe, gostei muito do seu portfólio em CodeIgniter 4!',
        ]);

        $result->assertOK();
        $json = json_decode($result->getJSON(), true);
        $this->assertTrue($json['ok']);
        $this->assertArrayHasKey('whatsappUrl', $json);
        $this->assertStringStartsWith('https://wa.me/5585992591642?text=', $json['whatsappUrl']);
        $this->assertStringContainsString('Recrutador', $json['whatsappUrl']);

        $messagesFile = WRITEPATH . 'contacts' . DIRECTORY_SEPARATOR . 'messages.json';
        if (is_file($messagesFile)) {
            @unlink($messagesFile);
        }
    }
}
