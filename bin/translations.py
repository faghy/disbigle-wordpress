#!/usr/bin/env python3
"""Builds languages/: the .pot, and for each language the .po, .mo, .l10n.php and the
block editor's JSON. Translations live here; run `python3 bin/translations.py` after editing."""
import hashlib
import json
import os
import struct

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DOMAIN = 'share-on-disbigle'
OUT = os.path.join(ROOT, 'languages')
JS_FILE = 'block/editor.js'

DESCRIPTION = ('Adds a "Share on Disbigle" button to posts and pages, so readers can post them on '
               'Disbigle, the social network that connects Mastodon, diaspora* and Bluesky.')
HINT = ('You can also place the button yourself with the <strong>Share on Disbigle</strong> block '
        'or the <code>[disbigle_share]</code> shortcode.')
INTRO = ('Readers who click the button land on Disbigle with your title and link ready to post. '
         'If they are not signed in, Disbigle asks them to sign in or join first.')
SERVER_HINT = 'Where readers post what they share. Leave it as it is unless you run your own Disbigle server.'
SERVER_ERROR = 'The Disbigle server must be an https address, like https://app.disbigle.com.'
BLOCK_DESC = 'A button that shares this page on Disbigle.'
FULL = 'Logo and "Share on Disbigle"'

# (context, msgid, in_js)
STRINGS = [
    (None, 'Share on Disbigle', False),
    (None, DESCRIPTION, False),
    (None, 'Settings', False),
    (None, 'Disbigle server', False),
    (None, 'Show the button after', False),
    (None, 'Button', True),
    (None, SERVER_ERROR, False),
    (None, SERVER_HINT, False),
    (None, HINT, False),
    (None, FULL, True),
    (None, 'Logo only', True),
    (None, INTRO, False),
    (None, 'Show', True),
    (None, 'As in the plugin settings', True),
    (None, 'Position', False),
    (None, 'After the content', False),
    (None, 'Before the content', False),
    (None, 'Before and after the content', False),
    ('block title', 'Share on Disbigle', False),
    ('block description', BLOCK_DESC, False),
]

T = {
    'it_IT': {
        'Position': 'Posizione',
        'After the content': 'Dopo il contenuto',
        'Before the content': 'Prima del contenuto',
        'Before and after the content': 'Prima e dopo il contenuto',
        'Share on Disbigle': 'Condividi su Disbigle',
        DESCRIPTION: 'Aggiunge ad articoli e pagine il pulsante «Condividi su Disbigle», così chi legge può pubblicarli su Disbigle, il social che collega Mastodon, diaspora* e Bluesky.',
        'Settings': 'Impostazioni',
        'Disbigle server': 'Server Disbigle',
        'Show the button after': 'Mostra il pulsante dopo',
        'Button': 'Pulsante',
        SERVER_ERROR: 'Il server Disbigle deve essere un indirizzo https, come https://app.disbigle.com.',
        SERVER_HINT: 'Dove i lettori pubblicano ciò che condividono. Lascialo così, a meno che tu non abbia un tuo server Disbigle.',
        HINT: 'Puoi anche mettere il pulsante dove vuoi con il blocco <strong>Condividi su Disbigle</strong> o lo shortcode <code>[disbigle_share]</code>.',
        FULL: 'Logo e «Condividi su Disbigle»',
        'Logo only': 'Solo il logo',
        INTRO: 'Chi clicca il pulsante arriva su Disbigle con titolo e link già pronti da pubblicare. Se non ha fatto l\'accesso, Disbigle gli chiede prima di entrare o di iscriversi.',
        'Show': 'Mostra',
        'As in the plugin settings': 'Come nelle impostazioni del plugin',
        BLOCK_DESC: 'Un pulsante che condivide questa pagina su Disbigle.',
    },
    'es_ES': {
        'Position': 'Posición',
        'After the content': 'Después del contenido',
        'Before the content': 'Antes del contenido',
        'Before and after the content': 'Antes y después del contenido',
        'Share on Disbigle': 'Compartir en Disbigle',
        DESCRIPTION: 'Añade a entradas y páginas el botón «Compartir en Disbigle», para que tus lectores puedan publicarlas en Disbigle, la red social que conecta Mastodon, diaspora* y Bluesky.',
        'Settings': 'Ajustes',
        'Disbigle server': 'Servidor de Disbigle',
        'Show the button after': 'Mostrar el botón después de',
        'Button': 'Botón',
        SERVER_ERROR: 'El servidor de Disbigle debe ser una dirección https, como https://app.disbigle.com.',
        SERVER_HINT: 'Donde los lectores publican lo que comparten. Déjalo así, salvo que tengas tu propio servidor de Disbigle.',
        HINT: 'También puedes colocar el botón donde quieras con el bloque <strong>Compartir en Disbigle</strong> o el shortcode <code>[disbigle_share]</code>.',
        FULL: 'Logo y «Compartir en Disbigle»',
        'Logo only': 'Solo el logo',
        INTRO: 'Quien hace clic en el botón llega a Disbigle con el título y el enlace listos para publicar. Si no ha iniciado sesión, Disbigle le pide antes que entre o se registre.',
        'Show': 'Mostrar',
        'As in the plugin settings': 'Como en los ajustes del plugin',
        BLOCK_DESC: 'Un botón que comparte esta página en Disbigle.',
    },
    'fr_FR': {
        'Position': 'Position',
        'After the content': 'Après le contenu',
        'Before the content': 'Avant le contenu',
        'Before and after the content': 'Avant et après le contenu',
        'Share on Disbigle': 'Partager sur Disbigle',
        DESCRIPTION: 'Ajoute aux articles et aux pages le bouton « Partager sur Disbigle », pour que vos lecteurs puissent les publier sur Disbigle, le réseau social qui relie Mastodon, diaspora* et Bluesky.',
        'Settings': 'Réglages',
        'Disbigle server': 'Serveur Disbigle',
        'Show the button after': 'Afficher le bouton après',
        'Button': 'Bouton',
        SERVER_ERROR: 'Le serveur Disbigle doit être une adresse https, comme https://app.disbigle.com.',
        SERVER_HINT: 'Là où vos lecteurs publient ce qu\'ils partagent. Laissez tel quel, sauf si vous avez votre propre serveur Disbigle.',
        HINT: 'Vous pouvez aussi placer le bouton où vous voulez avec le bloc <strong>Partager sur Disbigle</strong> ou le shortcode <code>[disbigle_share]</code>.',
        FULL: 'Logo et « Partager sur Disbigle »',
        'Logo only': 'Logo seul',
        INTRO: 'En cliquant sur le bouton, on arrive sur Disbigle avec le titre et le lien prêts à publier. Sans connexion, Disbigle demande d\'abord de se connecter ou de s\'inscrire.',
        'Show': 'Afficher',
        'As in the plugin settings': 'Comme dans les réglages de l\'extension',
        BLOCK_DESC: 'Un bouton qui partage cette page sur Disbigle.',
    },
    'de_DE': {
        'Position': 'Position',
        'After the content': 'Nach dem Inhalt',
        'Before the content': 'Vor dem Inhalt',
        'Before and after the content': 'Vor und nach dem Inhalt',
        'Share on Disbigle': 'Auf Disbigle teilen',
        DESCRIPTION: 'Fügt Beiträgen und Seiten die Schaltfläche „Auf Disbigle teilen“ hinzu, damit deine Leser sie auf Disbigle posten können, dem sozialen Netzwerk, das Mastodon, diaspora* und Bluesky verbindet.',
        'Settings': 'Einstellungen',
        'Disbigle server': 'Disbigle-Server',
        'Show the button after': 'Schaltfläche anzeigen nach',
        'Button': 'Schaltfläche',
        SERVER_ERROR: 'Der Disbigle-Server muss eine https-Adresse sein, z. B. https://app.disbigle.com.',
        SERVER_HINT: 'Wo deine Leser posten, was sie teilen. Lass es so, außer du betreibst einen eigenen Disbigle-Server.',
        HINT: 'Du kannst die Schaltfläche auch selbst platzieren, mit dem Block <strong>Auf Disbigle teilen</strong> oder dem Shortcode <code>[disbigle_share]</code>.',
        FULL: 'Logo und „Auf Disbigle teilen“',
        'Logo only': 'Nur das Logo',
        INTRO: 'Wer auf die Schaltfläche klickt, landet auf Disbigle mit Titel und Link, fertig zum Posten. Wer nicht angemeldet ist, wird zuerst gebeten, sich anzumelden oder zu registrieren.',
        'Show': 'Anzeigen',
        'As in the plugin settings': 'Wie in den Plugin-Einstellungen',
        BLOCK_DESC: 'Eine Schaltfläche, die diese Seite auf Disbigle teilt.',
    },
    'zh_CN': {
        'Position': '位置',
        'After the content': '内容之后',
        'Before the content': '内容之前',
        'Before and after the content': '内容前后',
        'Share on Disbigle': '分享到 Disbigle',
        DESCRIPTION: '在文章和页面中添加「分享到 Disbigle」按钮，读者可以将其发布到 Disbigle——连接 Mastodon、diaspora* 和 Bluesky 的社交网络。',
        'Settings': '设置',
        'Disbigle server': 'Disbigle 服务器',
        'Show the button after': '在以下内容后显示按钮',
        'Button': '按钮',
        SERVER_ERROR: 'Disbigle 服务器必须是 https 地址，例如 https://app.disbigle.com。',
        SERVER_HINT: '读者发布分享内容的地方。除非你有自己的 Disbigle 服务器，否则请保持不变。',
        HINT: '你也可以使用<strong>分享到 Disbigle</strong>区块或 <code>[disbigle_share]</code> 简码自行放置按钮。',
        FULL: '标志和「分享到 Disbigle」',
        'Logo only': '仅标志',
        INTRO: '点击按钮的读者会进入 Disbigle，标题和链接已准备好发布。如果尚未登录，Disbigle 会先请他们登录或注册。',
        'Show': '显示',
        'As in the plugin settings': '与插件设置相同',
        BLOCK_DESC: '将此页面分享到 Disbigle 的按钮。',
    },
}


def po_str(s):
    return '"' + s.replace('\\', '\\\\').replace('"', '\\"').replace('\n', '\\n') + '"'


def header(lang):
    h = ('Project-Id-Version: Share on Disbigle 1.0.0\n'
         'Report-Msgid-Bugs-To: https://github.com/faghy/disbigle-wordpress/issues\n'
         'MIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\n'
         'X-Domain: share-on-disbigle\n')
    if lang:
        h += f'Language: {lang}\nPlural-Forms: nplurals=2; plural=(n != 1);\n'
    return h


def write_po(path, lang, tr):
    lines = ['msgid ""', 'msgstr ""'] + [po_str(l + '\n') for l in header(lang).rstrip('\n').split('\n')] + ['']
    for ctx, msgid, in_js in STRINGS:
        lines.append(f'#: {JS_FILE if in_js else "share-on-disbigle.php"}')
        if ctx:
            lines.append(f'msgctxt {po_str(ctx)}')
        lines += [f'msgid {po_str(msgid)}', f'msgstr {po_str(tr.get(msgid, "") if tr else "")}', '']
    open(path, 'w', encoding='utf-8').write('\n'.join(lines))


def key(ctx, msgid):
    return f'{ctx}\x04{msgid}' if ctx else msgid


def write_mo(path, entries):
    items = sorted(entries.items())
    ids = [k.encode() for k, _ in items]
    strs = [v.encode() for _, v in items]
    n = len(items)
    off_ids = 7 * 4
    off_strs = off_ids + n * 8
    data_start = off_strs + n * 8
    id_table, str_table, blob = [], [], b''
    for b in ids:
        id_table.append((len(b), data_start + len(blob)))
        blob += b + b'\0'
    for b in strs:
        str_table.append((len(b), data_start + len(blob)))
        blob += b + b'\0'
    out = struct.pack('<7I', 0x950412de, 0, n, off_ids, off_strs, 0, 0)
    out += b''.join(struct.pack('<2I', *t) for t in id_table)
    out += b''.join(struct.pack('<2I', *t) for t in str_table)
    open(path, 'wb').write(out + blob)


def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


def write_l10n_php(path, lang, messages):
    body = ',\n'.join(f'\t\t{php_str(k)} => {php_str(v)}' for k, v in sorted(messages.items()))
    open(path, 'w', encoding='utf-8').write(
        "<?php\n// Generated by bin/translations.py.\nreturn array(\n"
        f"\t'domain' => 'share-on-disbigle',\n\t'language' => {php_str(lang)},\n"
        f"\t'plural-forms' => 'nplurals=2; plural=(n != 1);',\n\t'messages' => array(\n{body},\n\t),\n);\n")


def main():
    os.makedirs(OUT, exist_ok=True)
    write_po(os.path.join(OUT, f'{DOMAIN}.pot'), None, None)
    js_hash = hashlib.md5(JS_FILE.encode()).hexdigest()
    for lang, tr in T.items():
        write_po(os.path.join(OUT, f'{DOMAIN}-{lang}.po'), lang, tr)
        messages = {key(c, m): tr[m] for c, m, _ in STRINGS if m in tr}
        write_mo(os.path.join(OUT, f'{DOMAIN}-{lang}.mo'), {'': header(lang), **messages})
        write_l10n_php(os.path.join(OUT, f'{DOMAIN}-{lang}.l10n.php'), lang, messages)
        js = {m: [tr[m]] for c, m, in_js in STRINGS if in_js and not c and m in tr}
        jed = {'translation-revision-date': '', 'generator': 'bin/translations.py', 'domain': 'messages',
               'locale_data': {'messages': {'': {'domain': 'messages', 'lang': lang,
                                                 'plural-forms': 'nplurals=2; plural=(n != 1);'}, **js}}}
        open(os.path.join(OUT, f'{DOMAIN}-{lang}-{js_hash}.json'), 'w', encoding='utf-8').write(
            json.dumps(jed, ensure_ascii=False, indent='\t') + '\n')


if __name__ == '__main__':
    main()
