import {checkInstalled} from './designer-package.mjs';
import {readFileSync} from 'node:fs';
import {createHash} from 'node:crypto';
import assert from 'node:assert/strict';
import {validateCatalogs} from './localization-catalog.mjs';

// The existing entry point now verifies the pinned shared package, read-only.
const manifest = checkInstalled();
const base = new URL('../Z2MAutomations/visualization/', import.meta.url);
const catalogs = Object.fromEntries(['de', 'en'].map(language => [language, JSON.parse(readFileSync(new URL('locales/' + language + '.json', base), 'utf8'))]));
validateCatalogs(catalogs);
const messages = JSON.parse(readFileSync(new URL('locales/messages.json', base), 'utf8'));
for (const module of ['Z2MAutomations', 'Z2MConnection']) {
    const native = JSON.parse(readFileSync(new URL('../' + module + '/locale.json', import.meta.url), 'utf8'));
    const form = JSON.parse(readFileSync(new URL('../' + module + '/form.json', import.meta.url), 'utf8'));
    // Donation and tile controls are rendered only in the native console.
    const donation = form.actions.find(item => item.name === 'PayPalDonation');
    const nativeOnly = new Set(donation?.items.map(item => item.caption));
    if (module === 'Z2MAutomations') {
        for (const caption of [
            'Tile designer',
            'The line below the message shows the status color. Violet marks keyboard focus unless the design supplies an accent.',
            'Focused buttons use 18% design accent over the card. Pressed buttons use the full accent.',
            'Status messages, button labels and borders',
            'Background of the outer tile',
            'Keyboard focus around a button',
            'Only the outer tile changes. The embedded editor keeps its own theme.'
        ]) {
            assert.ok(native.translations.de[caption], 'Missing German tile caption: ' + caption);
            nativeOnly.add(caption);
        }
    }
    for (const [english, german] of Object.entries(native.translations.de)) {
        if (!english || !german || typeof german !== 'string' || nativeOnly.has(english)) continue;
        const key = 'server.' + createHash('sha256').update(english).digest('hex').slice(0, 16);
        assert.ok(Object.hasOwn(catalogs.en, key), 'Update the canonical shared catalog: ' + key);
        assert.deepEqual(messages[key], [german, english], 'Update the shared native presentation template: ' + key);
    }
}
console.log('Gemeinsames Designer-Paket unverändert: ' + manifest.version + ' / ' + manifest.content.slice(0, 12));
