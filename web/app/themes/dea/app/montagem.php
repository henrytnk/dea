<?php

/**
 * Montagem Express: the vestment builder data and its quote request form.
 */

namespace App;

/**
 * Builder options. Images are served from the live site's builder folder.
 */
function dea_montagem_data(): array
{
    static $data;

    return $data ??= json_decode(file_get_contents(get_theme_file_path('resources/data/montagem.json')), true);
}

/**
 * Find one option by id inside the data tree.
 */
function dea_montagem_find(string $id): ?array
{
    $found = null;
    $walk = function ($node) use (&$walk, &$found, $id) {
        if ($found || ! is_array($node)) {
            return;
        }
        if (($node['id'] ?? null) === $id && isset($node['label'])) {
            $found = $node;

            return;
        }
        foreach ($node as $child) {
            $walk($child);
        }
    };
    $walk(dea_montagem_data()['options']);

    return $found;
}

/**
 * Handle the quote request.
 */
function dea_montagem_submit(): void
{
    $back = wp_get_referer() ?: home_url('/personalizacao-casula/');
    $fail = fn (string $code) => wp_safe_redirect(add_query_arg('montagem', $code, $back).'#orcamento-montagem') && exit;

    if (! isset($_POST['_dea_montagem']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_dea_montagem'])), 'dea_montagem')) {
        $fail('erro');
    }

    // Honeypot: bots fill every field.
    if (! empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('montagem', 'enviado', $back).'#orcamento-montagem');
        exit;
    }

    $field = fn (string $key) => sanitize_text_field(wp_unslash($_POST[$key] ?? ''));
    $nome = $field('nome');
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $cpf = preg_replace('/\D/', '', $field('cpf'));
    $cep = preg_replace('/\D/', '', $field('cep'));
    $telefone = $field('telefone');
    $mensagem = sanitize_textarea_field(wp_unslash($_POST['mensagem'] ?? ''));

    if (! $nome || ! is_email($email) || strlen($cpf) !== 11 || strlen($cep) !== 8 || strlen(preg_replace('/\D/', '', $telefone)) < 10) {
        $fail('campos');
    }

    $steps = ['model' => 'Modelo', 'fabric' => 'Tecido e cor', 'orphrey' => 'Galão', 'placement' => 'Posição do galão', 'medallion' => 'Medalhão', 'front' => 'Símbolo na frente', 'back' => 'Símbolo nas costas'];
    $chosen = [];
    foreach ($steps as $key => $label) {
        $id = sanitize_key(wp_unslash($_POST['escolha'][$key] ?? ''));
        if ($id && ($option = dea_montagem_find($id))) {
            $chosen[$label] = $option;
        }
    }

    if (count($chosen) < 4) {
        $fail('incompleto');
    }

    $data = dea_montagem_data();
    $base = $data['base'];
    $uploads = $data['uploads'];
    $rows = '';
    $layers = '';
    foreach ($chosen as $label => $option) {
        // Catalog options carry a photo from the shop's uploads; builder options carry their own thumbnail.
        $thumb = ! empty($option['swatch']) ? $uploads.preg_replace('/(\.\w+)$/', '-150x150$1', $option['swatch'])
            : (! empty($option['photo']) ? $uploads.$option['photo'] : (! empty($option['thumb']) ? $base.$option['thumb'] : ''));
        $rows .= sprintf(
            '<tr><td style="padding:8px 12px;border-bottom:1px solid #e4e7ee;color:#5c6180">%s</td><td style="padding:8px 12px;border-bottom:1px solid #e4e7ee"><img src="%s" width="40" height="40" style="vertical-align:middle;border-radius:6px;margin-right:8px" alt=""> %s</td></tr>',
            esc_html($label),
            esc_url($thumb),
            esc_html($option['label'])
        );
        if (! empty($option['swatch'])) {
            $layers .= sprintf('<li><a href="%1$s">%2$s</a></li>', esc_url($uploads.$option['swatch']), esc_html($label));
        } elseif (! empty($option['src']) && $label !== 'Modelo') {
            $layers .= sprintf('<li><a href="%1$s">%2$s</a></li>', esc_url($base.$option['src']), esc_html($label));
        }
    }

    $body = sprintf(
        '<div style="font-family:Arial,sans-serif;color:#0e1748;font-size:14px;line-height:1.6">
          <h2 style="font-family:Georgia,serif;font-weight:normal">Nova personalização – Montagem Express</h2>
          <p><strong>Nome:</strong> %s<br><strong>CPF:</strong> %s<br><strong>E-mail:</strong> %s<br><strong>CEP:</strong> %s<br><strong>Telefone:</strong> %s</p>
          <p><strong>Mensagem:</strong><br>%s</p>
          <h3 style="font-family:Georgia,serif;font-weight:normal">Escolhas</h3>
          <table cellspacing="0" cellpadding="0" style="border-collapse:collapse">%s</table>
          <p style="margin-top:16px"><strong>Camadas da imagem</strong> (sobrepostas, na ordem):</p><ol>%s</ol>
        </div>',
        esc_html($nome),
        esc_html(substr($cpf, 0, 3).'.'.substr($cpf, 3, 3).'.'.substr($cpf, 6, 3).'-'.substr($cpf, 9)),
        esc_html($email),
        esc_html(substr($cep, 0, 5).'-'.substr($cep, 5)),
        esc_html($telefone),
        nl2br(esc_html($mensagem ?: '—')),
        $rows,
        $layers
    );

    $to = apply_filters('dea_montagem_recipient', get_option('admin_email'));
    $sent = wp_mail(
        $to,
        sprintf('Montagem Express: %s – %s', $chosen['Modelo']['label'] ?? 'Peça', $nome),
        $body,
        ['Content-Type: text/html; charset=UTF-8', sprintf('Reply-To: %s <%s>', $nome, $email)]
    );

    wp_safe_redirect(add_query_arg('montagem', $sent ? 'enviado' : 'erro', $back).'#orcamento-montagem');
    exit;
}

add_action('admin_post_dea_montagem', __NAMESPACE__.'\\dea_montagem_submit');
add_action('admin_post_nopriv_dea_montagem', __NAMESPACE__.'\\dea_montagem_submit');
