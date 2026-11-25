/**
 * Translate a Spanish source string using the lang/{locale}.json entries exposed
 * by the base layout, mirroring Laravel's __() (falls back to the key itself).
 */
function t(key, replace = {}) {
    let text = (window.BL_TRANSLATIONS && window.BL_TRANSLATIONS[key]) || key;

    // Longest placeholders first so ":count" never clobbers ":countries".
    Object.keys(replace)
        .sort((a, b) => b.length - a.length)
        .forEach((name) => {
            text = text.split(':' + name).join(String(replace[name]));
        });

    return text;
}
