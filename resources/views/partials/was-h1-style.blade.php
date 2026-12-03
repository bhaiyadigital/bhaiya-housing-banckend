{{-- Editor content prints its <h1> as <h2 class="was-h1"> (App\Support\Html::demoteH1).
     These rules give it the same look the typography plugin gave the original <h1>. --}}
<style>
    .prose:not(.blog-content-area) h2.was-h1 {
        margin-top: 0;
        font-size: 2.25em;
        font-weight: 800;
        line-height: 1.11111;
    }

    .prose:not(.blog-content-area) h2.was-h1:not(:last-child) {
        margin-bottom: .888889em;
    }

    .prose-sm:not(.blog-content-area) h2.was-h1 {
        font-size: 2.14286em;
        line-height: 1.2;
    }

    .prose-sm:not(.blog-content-area) h2.was-h1:not(:last-child) {
        margin-bottom: .8em;
    }

    /* the plugin removes the space above whatever follows an <h2>; an <h1> did not do that */
    .prose:not(.blog-content-area) h2.was-h1 + h2:not(.was-h1) { margin-top: 2em; }
    .prose:not(.blog-content-area) h2.was-h1 + h3 { margin-top: 1.6em; }
    .prose:not(.blog-content-area) h2.was-h1 + h4 { margin-top: 1.5em; }
    .prose-sm:not(.blog-content-area) h2.was-h1 + h2:not(.was-h1) { margin-top: 1.6em; }
    .prose-sm:not(.blog-content-area) h2.was-h1 + h3 { margin-top: 1.55556em; }
    .prose-sm:not(.blog-content-area) h2.was-h1 + h4 { margin-top: 1.42857em; }

    .prose h2.was-h1 strong {
        font-weight: 900;
    }

    .prose h2.was-h1 code {
        font-size: inherit;
    }

    .blog-content-area h2.was-h1 + p {
        margin-top: 1.14286em;
    }

    .blog-content-area h2.was-h1 {
        font-size: 2.2rem;
        border-left: 0;
        padding-left: 0;
    }
</style>
