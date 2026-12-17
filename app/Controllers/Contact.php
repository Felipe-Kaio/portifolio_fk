<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\PortfolioData;

class Contact extends BaseController
{
    public function send(): ResponseInterface|RedirectResponse
    {
        $isAjax = $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json');

        // Honeypot anti-spam (campo invisível que humanos não preenchem)
        if (trim((string) $this->request->getPost('website')) !== '') {
            return $this->respondResult(
                $isAjax,
                true,
                'Mensagem recebida com sucesso!',
                [],
                200
            );
        }

        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[150]',
            'subject' => 'required|min_length[3]|max_length[140]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Informe seu nome.',
                'min_length' => 'O nome precisa ter pelo menos 2 caracteres.',
            ],
            'email' => [
                'required'    => 'Informe seu e-mail.',
                'valid_email' => 'Digite um endereço de e-mail válido.',
            ],
            'subject' => [
                'required'   => 'Informe o assunto da mensagem.',
                'min_length' => 'O assunto precisa ter pelo menos 3 caracteres.',
            ],
            'message' => [
                'required'   => 'Escreva sua mensagem.',
                'min_length' => 'A mensagem precisa ter pelo menos 10 caracteres.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return $this->respondResult(
                $isAjax,
                false,
                'Revise os campos destacados antes de enviar.',
                $this->validator->getErrors(),
                422
            );
        }

        $entry = [
            'id'         => bin2hex(random_bytes(8)),
            'created_at' => date('c'),
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => trim((string) $this->request->getPost('email')),
            'subject'    => trim((string) $this->request->getPost('subject')),
            'message'    => trim((string) $this->request->getPost('message')),
            'ip'         => $this->request->getIPAddress(),
        ];

        $this->persistMessage($entry);

        $whatsappUrl = $this->buildWhatsAppUrl($entry);

        return $this->respondResult(
            $isAjax,
            true,
            'Tudo certo! Redirecionando para o WhatsApp com sua mensagem pronta...',
            [],
            200,
            $whatsappUrl
        );
    }

    /**
     * Monta a URL oficial do WhatsApp com os dados validados do formulário.
     *
     * @param array<string, string> $entry
     */
    private function buildWhatsAppUrl(array $entry): ?string
    {
        $portfolio = config(PortfolioData::class);
        $rawPhone  = (string) ($portfolio->profile['whatsapp'] ?? '');
        $phone     = preg_replace('/\D+/', '', $rawPhone);

        if ($phone === '') {
            return null;
        }

        $text = implode("\n", [
            'Olá Felipe! Vim pelo seu portfólio (FK developer).',
            '',
            '*Nome:* ' . $entry['name'],
            '*E-mail:* ' . $entry['email'],
            '*Assunto:* ' . $entry['subject'],
            '*Mensagem:* ' . $entry['message'],
        ]);

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
    }

    /**
     * Salva mensagens em writable/contacts/messages.json como histórico local.
     *
     * @param array<string, string> $entry
     */
    private function persistMessage(array $entry): void
    {
        $dir = WRITEPATH . 'contacts';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file     = $dir . DIRECTORY_SEPARATOR . 'messages.json';
        $existing = [];

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        array_unshift($existing, $entry);

        file_put_contents(
            $file,
            json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    /**
     * @param array<string, string> $errors
     */
    private function respondResult(
        bool $isAjax,
        bool $ok,
        string $message,
        array $errors,
        int $statusCode,
        ?string $whatsappUrl = null
    ): ResponseInterface|RedirectResponse {
        if ($isAjax) {
            $payload = [
                'ok'       => $ok,
                'message'  => $message,
                'errors'   => $errors,
                'csrfName' => csrf_token(),
                'csrfHash' => csrf_hash(),
            ];

            if ($whatsappUrl !== null) {
                $payload['whatsappUrl'] = $whatsappUrl;
            }

            return $this->response
                ->setStatusCode($statusCode)
                ->setJSON($payload);
        }

        if (! $ok) {
            return redirect()
                ->to(site_url('/') . '#contato')
                ->withInput()
                ->with('contact_errors', $errors)
                ->with('contact_error_message', $message);
        }

        if ($whatsappUrl !== null) {
            return redirect()->to($whatsappUrl);
        }

        return redirect()
            ->to(site_url('/') . '#contato')
            ->with('contact_success', $message);
    }
}
