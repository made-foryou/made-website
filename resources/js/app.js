// Every behaviour of the site is a module of its own in ./modules, imported
// here. The pages work without JavaScript; a module only adds to them.

import { startCookies } from './modules/cookies.js';
import { startFooter } from './modules/footer.js';
import { startHeader } from './modules/header.js';
import { startStrips } from './modules/strips.js';

document.querySelectorAll('[data-header]').forEach(startHeader);
document.querySelectorAll('[data-footer]').forEach(startFooter);
document.querySelectorAll('main').forEach(startStrips);
document.querySelectorAll('[data-cookies]').forEach(startCookies);
