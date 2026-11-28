import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Frontend module
                'Modules/Frontend/resources/assets/js/app.js',
                'Modules/Frontend/resources/assets/js/home/index.js',
                'Modules/Frontend/resources/assets/js/blog/index.js',
                'Modules/Frontend/resources/assets/js/contact/index.js',
                'Modules/Frontend/resources/assets/js/products/index.js',
                'Modules/Frontend/resources/assets/js/products/show.js',
                'Modules/Frontend/resources/assets/sass/contact-us/style.scss',

                // Backend (admin) module
                'Modules/Backend/resources/assets/js/app.js',
                'Modules/Backend/resources/assets/sass/login.scss',
                'Modules/Backend/resources/assets/js/login.js',
                'Modules/Backend/resources/assets/sass/dashboard.scss',
                'Modules/Backend/resources/assets/js/profile/edit.js',
                'Modules/Backend/resources/assets/sass/users/index.scss',
                'Modules/Backend/resources/assets/js/roles/index.js',
                'Modules/Backend/resources/assets/js/roles/create.js',
                'Modules/Backend/resources/assets/js/roles/edit.js',
                'Modules/Backend/resources/assets/js/users/admin.js',
                'Modules/Backend/resources/assets/js/users/create.js',
                'Modules/Backend/resources/assets/js/users/edit.js',
                'Modules/Backend/resources/assets/js/users/phone.js',
                'Modules/Backend/resources/assets/js/brand/index.js',
                'Modules/Backend/resources/assets/js/attribute/index.js',
                'Modules/Backend/resources/assets/js/product/index.js',
                'Modules/Backend/resources/assets/js/product/form.js',
                'Modules/Backend/resources/assets/sass/product/form.scss',
                'Modules/Backend/resources/assets/js/blog-category/index.js',
                'Modules/Backend/resources/assets/js/blog/index.js',
                'Modules/Backend/resources/assets/js/blog/form.js',
                'Modules/Backend/resources/assets/js/testimonial/index.js',
                'Modules/Backend/resources/assets/js/cms/contact.js',
                'Modules/Backend/resources/assets/js/cms/home.js',
                'Modules/Backend/resources/assets/js/setting/index.js',
                'Modules/Backend/resources/assets/js/contact/index.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
