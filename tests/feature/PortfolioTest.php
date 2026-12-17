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

    public function testHomePageLoadsWithAllSections(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('Felipe Kaio');
        $result->assertSee('INTRODUCTION');
        $result->assertSee('SKILLS');
        $result->assertSee('PRINCIPAIS SISTEMAS');
        $result->assertSee('MEU CURRÍCULO');
    }

    public function testProjectDetailPageLoads(): void
    {
        $result = $this->get('projeto/sistema-gestao-financeira');

        $result->assertOK();
        $result->assertSee('FinFlow');
        $result->assertSee('Visão Geral');
    }

    public function testUnknownProjectReturns404(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('projeto/slug-que-nao-existe');
    }

    public function testResumePageLoads(): void
    {
        $result = $this->get('curriculo');

        $result->assertOK();
        $result->assertSee('CURRICULUM VITAE');
        $result->assertSee('Felipe Kaio');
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

        // Limpa arquivo temporário gerado pelo teste
        $messagesFile = WRITEPATH . 'contacts' . DIRECTORY_SEPARATOR . 'messages.json';
        if (is_file($messagesFile)) {
            @unlink($messagesFile);
        }
    }
}
