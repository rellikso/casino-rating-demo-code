<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $documentationTitle }}</title>

    <!-- Swagger UI CSS from CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@4/swagger-ui.css">
    <link rel="icon" type="image/png" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@4/favicon-32x32.png" sizes="32x32"/>
    <link rel="icon" type="image/png" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@4/favicon-16x16.png" sizes="16x16"/>

    <style>
        html { box-sizing: border-box; overflow-y: scroll; }
        *, *:before, *:after { box-sizing: inherit; }
        body { margin:0; background: #fafafa; }
    </style>

    @if(config('l5-swagger.defaults.ui.display.dark_mode'))
        <style>
            body#dark-mode, #dark-mode .scheme-container { background: #1b1b1b; }
            #dark-mode .scheme-container, #dark-mode .opblock .opblock-section-header {
                box-shadow: 0 1px 2px 0 rgba(255,255,255,0.15);
            }
            #dark-mode .operation-filter-input, 
            #dark-mode input[type=text],
            #dark-mode textarea { background: #343434; color: #e7e7e7; }
            #dark-mode .title, #dark-mode li, #dark-mode p, #dark-mode table, 
            #dark-mode h1, h2, h3, h4, h5, #dark-mode .btn { color: #e7e7e7; }
            #dark-mode table thead tr td, #dark-mode table thead tr th { border-color: rgba(120,120,120,.2); }
            #dark-mode .opblock.opblock-post { background: rgba(73,204,144,.25); }
            #dark-mode .opblock.opblock-get { background: rgba(97,175,254,.25); }
            #dark-mode .opblock.opblock-put { background: rgba(252,161,48,.25); }
            #dark-mode .opblock.opblock-delete { background: rgba(249,62,62,.25); }
            #dark-mode svg:not(:root) { fill: #e7e7e7; }
        </style>
    @endif
</head>

<body @if(config('l5-swagger.defaults.ui.display.dark_mode')) id="dark-mode" @endif>
<div id="swagger-ui"></div>

<!-- Swagger UI JS from CDN -->
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@4/swagger-ui-bundle.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@4/swagger-ui-standalone-preset.js"></script>

<script>
window.onload = function() {
    const urls = [];

    @foreach($urlsToDocs as $title => $url)
        // Force HTTPS
        let secureUrl = "{{ $url }}".replace(/^http:\/\//i, 'https://');
        urls.push({ name: "{{ $title }}", url: secureUrl });
    @endforeach

    const ui = SwaggerUIBundle({
        dom_id: '#swagger-ui',
        urls: urls,
        "urls.primaryName": "{{ $documentationTitle }}",
        operationsSorter: {!! isset($operationsSorter) ? '"' . $operationsSorter . '"' : 'null' !!},
        configUrl: {!! isset($configUrl) ? '"' . $configUrl . '"' : 'null' !!},
        validatorUrl: {!! isset($validatorUrl) ? '"' . $validatorUrl . '"' : 'null' !!},
        oauth2RedirectUrl: "{{ route('l5-swagger.'.$documentation.'.oauth2_callback', [], $useAbsolutePath) }}",
        requestInterceptor: function(request) {
            request.headers['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
            return request;
        },
        presets: [ SwaggerUIBundle.presets.apis, SwaggerUIStandalonePreset ],
        plugins: [ SwaggerUIBundle.plugins.DownloadUrl ],
        layout: "StandaloneLayout",
        docExpansion: "{!! config('l5-swagger.defaults.ui.display.doc_expansion', 'none') !!}",
        deepLinking: true,
        filter: {!! config('l5-swagger.defaults.ui.display.filter') ? 'true' : 'false' !!},
        persistAuthorization: "{!! config('l5-swagger.defaults.ui.authorization.persist_authorization') ? 'true' : 'false' !!}"
    });

    window.ui = ui;

    @if(in_array('oauth2', array_column(config('l5-swagger.defaults.securityDefinitions.securitySchemes'), 'type')))
        ui.initOAuth({
            usePkceWithAuthorizationCodeGrant: "{!! (bool)config('l5-swagger.defaults.ui.authorization.oauth2.use_pkce_with_authorization_code_grant') !!}"
        });
    @endif
};
</script>
</body>
</html>
