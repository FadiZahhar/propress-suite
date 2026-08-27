# Architecture

`ProPress Foundation` is a block parent theme. `ProPress Classic Bridge` is an independent classic/hybrid theme. They do not inherit from each other. Child themes contain branding and presentation changes. `ProPress Blocks` contains portable dynamic functionality. Integrations, custom post types, APIs, forms, payments, and commerce rules belong in project plugins.

The suite follows dependency direction: WordPress core → parent theme → child presentation, while plugins remain theme-independent.
