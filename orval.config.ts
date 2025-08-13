// orval.config.ts
export default {
    mathSchool: {
        input: 'storage/app/private/scribe/openapi.yaml',
        output: {
            target: 'resources/js/api/generated.ts',
            schemas: 'resources/js/api/models',     // OpenAPI-derived schema models
            client: 'react-query',                  // generates React Query hooks
            httpClient: 'fetch',
            override: {
                mutator: {
                    path: 'resources/js/api/fetcher.ts', // inject auth headers, baseUrl, etc.
                    name: 'fetcher',
                },
            },
        },
    },
};
