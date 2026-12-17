/**
 * The Video widget's background script must treat a video or poster path as
 * text. The path comes from the data-vide-bg attribute of any element on the
 * page, including elements in a post written by someone who may not use raw HTML.
 *
 * Runs against the readable and the minified copy, because WordPress loads the
 * minified one and both are patched by hand. To test another copy:
 * VIDE_DIR=/path/to/assets/js/vendor npm test
 */
import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import path from 'node:path';
import { test } from 'node:test';
import { JSDOM } from 'jsdom';

const root = path.resolve(import.meta.dirname, '..');
const dir = process.env.VIDE_DIR ?? path.join(root, 'assets/js/vendor');
const jquery = await readFile(path.join(root, 'node_modules/jquery/dist/jquery.js'), 'utf8');

/** Load a page, run jQuery and Vide, and record every element jQuery creates. */
async function render(file, body) {
  const { window } = new JSDOM(`<!doctype html><body>${body}</body>`, { runScripts: 'outside-only' });
  window.eval(jquery);
  window.eval(`
    window.created = [];
    var init = jQuery.fn.init;
    jQuery.fn.init = function (selector, context, rootjQuery) {
      var result = new init(selector, context, rootjQuery);
      if (typeof selector === 'string' && selector.charAt(0) === '<') {
        result.each(function () { window.created.push(this); });
      }
      return result;
    };
    jQuery.fn.init.prototype = jQuery.fn;
  `);
  window.eval(await readFile(path.join(dir, file), 'utf8'));
  await new Promise((resolve) => { window.jQuery(() => window.setTimeout(resolve, 0)); });
  return window;
}

const sources = (window) => [...window.document.querySelectorAll('video source')]
  .map((el) => [el.getAttribute('src'), el.getAttribute('type')]);
const posters = (window) => [...window.created].filter((el) => el.tagName === 'IMG')
  .map((el) => el.getAttribute('src'));

/** Elements the script made that carry an attribute it never sets itself. */
const unexpected = (window) => [...window.created]
  .flatMap((el) => [el, ...el.querySelectorAll('*')])
  .filter((el) => el.hasAttribute('data-marker') || el.tagName === 'MARK');

for (const file of ['jquery.vide.js', 'jquery.vide.min.js']) {
  test(`${file}: plays the widget's video with its poster`, async () => {
    const window = await render(file, `<div class="video-widget upload"
      data-vide-bg="mp4:https://example.com/a/clip.mp4, poster:https://example.com/a/still.jpg"
      data-vide-options="loop: false, position: 0% 0% ,autoplay: true,muted: true"></div>`);
    assert.deepEqual(sources(window), [['https://example.com/a/clip.mp4', 'video/mp4']]);
    assert.deepEqual(posters(window), ['gif', 'jpg', 'jpeg', 'png'].map((ext) => `https://example.com/a/still.${ext}`));
    const video = window.jQuery('.video-widget').data('vide').getVideoObject();
    assert.equal(video.tagName, 'VIDEO');
    assert.equal(video.autoplay, true);
    assert.equal(video.loop, false);
    assert.equal(video.muted, true);
  });

  test(`${file}: plays a path without a type in all three formats`, async () => {
    const window = await render(file, '<div data-vide-bg="/media/clip"></div>');
    assert.deepEqual(sources(window), [
      ['/media/clip.mp4', 'video/mp4'],
      ['/media/clip.webm', 'video/webm'],
      ['/media/clip.ogv', 'video/ogg'],
    ]);
  });

  const marker = 'a&quot; data-marker=&quot;1&quot;&gt;&lt;mark&gt;';
  for (const [name, value] of [
    ['poster', `mp4:/clip, poster:${marker}`],
    ['mp4', `mp4:${marker}, poster:/still`],
    ['webm', `webm:${marker}, poster:/still`],
    ['ogv', `ogv:${marker}, poster:/still`],
    ['path without a type', marker],
  ]) {
    test(`${file}: markup in the ${name} stays text`, async () => {
      const window = await render(file, `<div data-vide-bg="${value}"></div>`);
      assert.equal(window.document.querySelectorAll('video').length, 1, 'the video is still created');
      assert.deepEqual(unexpected(window).map((el) => el.outerHTML), []);
    });
  }
}
