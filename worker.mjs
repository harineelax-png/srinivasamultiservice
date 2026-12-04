import { createPhpWorker, vanillaAdapter } from '@workersphp/runtime';
import loader from '@workersphp/php-wasm-jspi/php8.5-web.mjs';
import wasm from '@workersphp/php-wasm-jspi/php8.5-web.mjs.wasm';
import { PhpBase } from '@workersphp/runtime/src/phpbase/PhpBase.mjs';

export default createPhpWorker({
  loader,
  wasm,
  PhpBaseClass: PhpBase,
  adapter: vanillaAdapter(),
  appFiles: {
    // Map your PHP files here. For example:
    '/app/index.php': '<?php echo "Hello from your PHP site on Cloudflare!";',
    // You can add more files like your contact.php here
  },
});