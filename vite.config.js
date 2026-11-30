<<<<<<< .merge_file_zluEIg
<<<<<<< HEAD
const dotenvExpand = require('dotenv-expand');
dotenvExpand(require('dotenv').config({ path: '../../.env'/*, debug: true*/ }));

=======
>>>>>>> .merge_file_Ik7u97
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

<<<<<<< .merge_file_zluEIg
export default defineConfig(
    {
        build: {
            outDir: '../../public/build-user',
            emptyOutDir: true,
            manifest: true,
        },
        plugins: [
            laravel(
                {
                    publicDirectory: '../../public',
                    buildDirectory: 'build-user',
                    input: [
                        __dirname + '/resources/assets/sass/app.scss',
                        __dirname + '/resources/assets/js/app.js'
                    ],
                    refresh: true,
                }
            ),
        ],
    }
);
=======
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

=======
>>>>>>> .merge_file_Ik7u97
export default defineConfig({
  plugins: [
    laravel({
      input: [
      'resources/css/app.css',
      'resources/js/app.js',
      ],
      refresh: true,
    }),
    tailwindcss(),
  ],
});
<<<<<<< .merge_file_zluEIg
>>>>>>> laraxot/dev
=======
>>>>>>> .merge_file_Ik7u97
