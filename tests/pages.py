"""Render public PHP entry points in a temporary copy with synthetic data only."""
import json
from pathlib import Path
import re
import shutil
import subprocess
import tempfile
import xml.etree.ElementTree as ET

for asset in [Path('sitemap.xml'), *Path('assets/img').glob('*.svg')]:
    ET.parse(asset)

with tempfile.TemporaryDirectory() as root:
    site = Path(root)
    shutil.copytree('inc', site / 'inc', ignore=shutil.ignore_patterns('*settings.inc.php*'))
    for entry in ['index', 'impressum', 'datenschutz']:
        shutil.copy(entry + '.php', site)

    def render(entry, page='', clean=True):
        code = ("$_SERVER['GHOSTEX_ROUTES']=1;" if clean else "")
        if page:
            code += "$_GET['seite']=" + repr(page) + ";"
        code += "require '" + entry + ".php';"
        if page == 'unknown':
            code += "if (http_response_code() !== 404) exit(1);"
        result = subprocess.run(['php', '-d', 'display_errors=stderr', '-r', code],
                                cwd=site, capture_output=True, text=True, check=True)
        assert not result.stderr, result.stderr
        html = result.stdout
        assert html.count('<h1') == 1
        assert 'href="/datenschutz.php"' in html and 'href="/impressum.php"' in html
        return html

    for clean in (True, False):
        for page in ['', 'betroffene', 'kontaktabbruch']:
            html = render('index', page, clean)
            if page:
                ids = re.findall(r' id="([^"]+)"', html)
                assert len(ids) == len(set(ids)), 'Doppelte ID'
                topics = re.findall(r'href="#([^"]+)" data-more="([^"]*)" data-next="([^"]*)"', html)
                keys = {key for key, _, _ in topics}
                assert len(keys) == len(topics) == 9
                for key, extra, follow in topics:
                    assert key in ids and all(part in ids for part in extra.split())
                    assert not follow or follow in keys
                for fragment in re.findall(r'href="#([^"]+)"', html):
                    assert fragment in ids, fragment
            data = json.loads(re.search(r'application/ld\+json">(.*?)</script>', html)[1])
            assert data['url'] in html.split('rel="canonical"')[1].split('>')[0]
    assert 'noindex' in render('index', 'unknown')
    for entry in ['impressum', 'datenschutz']:
        assert 'unvollständig' in render(entry)
    example = site / 'inc/settings.example.inc.php'
    config = site / 'inc/settings.inc.php'
    example.rename(config)
    config.write_text(config.read_text().replace("'email' => ''", "'email' => 'test@example.org'")
                      .replace("=> ''", "=> 'A & <b>Ü</b>'"))
    for entry in ['impressum', 'datenschutz']:
        html = render(entry)
        assert 'unvollständig' not in html and 'noindex' in html
        assert 'A &amp; &lt;b&gt;Ü' in html and '<b>Ü</b>' not in html
print('OK')
