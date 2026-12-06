// Every behaviour of the site is a module of its own in ./modules, imported
// here. The pages work without JavaScript; a module only adds to them.

import { startFooter } from './modules/footer.js';
import { startHeader } from './modules/header.js';

document.querySelectorAll('[data-header]').forEach(startHeader);
document.querySelectorAll('[data-footer]').forEach(startFooter);
