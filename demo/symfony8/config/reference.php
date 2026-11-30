<?php

// This file is auto-generated and is for apps only. Bundles SHOULD NOT rely on its content.

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\Component\Config\Loader\ParamConfigurator as Param;

/**
 * This class provides array-shapes for configuring the services and bundles of an application.
 *
 * Services declared with the config() method below are autowired and autoconfigured by default.
 *
 * This is for apps only. Bundles SHOULD NOT use it.
 *
 * Example:
 *
 *     ```php
 *     // config/services.php
 *     namespace Symfony\Component\DependencyInjection\Loader\Configurator;
 *
 *     return App::config([
 *         'services' => [
 *             'App\\' => [
 *                 'resource' => '../src/',
 *             ],
 *         ],
 *     ]);
 *     ```
 *
 * @psalm-type ImportsConfig = list<string|array{
 *     resource: string,
 *     type?: string|null,
 *     ignore_errors?: bool|'not_found',
 * }>
 * @psalm-type ParametersConfig = array<string, scalar|\UnitEnum|array<scalar|\UnitEnum|array<mixed>|Param|null>|Param|null>
 * @psalm-type ArgumentsType = list<mixed>|array<string, mixed>
 * @psalm-type CallType = array<string, ArgumentsType>|array{0:string, 1?:ArgumentsType, 2?:bool}|array{method:string, arguments?:ArgumentsType, returns_clone?:bool}
 * @psalm-type TagsType = list<string|array<string, array<string, mixed>>> // arrays inside the list must have only one element, with the tag name as the key
 * @psalm-type CallbackType = string|array{0:string|ReferenceConfigurator,1:string}|\Closure|ReferenceConfigurator|ExpressionConfigurator
 * @psalm-type DeprecationType = array{package: string, version: string, message?: string}
 * @psalm-type DefaultsType = array{
 *     public?: bool,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 * }
 * @psalm-type InstanceofType = array{
 *     shared?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     factory?: CallbackType,
 *     properties?: array<string, mixed>,
 *     configurator?: CallbackType,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 * }
 * @psalm-type DefinitionType = array{
 *     class?: string,
 *     file?: string,
 *     parent?: string,
 *     shared?: bool,
 *     synthetic?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     abstract?: bool,
 *     deprecated?: DeprecationType,
 *     factory?: CallbackType,
 *     configurator?: CallbackType,
 *     arguments?: ArgumentsType,
 *     properties?: array<string, mixed>,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     decorates?: string,
 *     decorates_tag?: string,
 *     decoration_within?: string|list<string>,
 *     decoration_around?: string|list<string>,
 *     decoration_inner_name?: string,
 *     decoration_priority?: int,
 *     decoration_on_invalid?: 'exception'|'ignore'|null,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 *     from_callable?: CallbackType,
 * }
 * @psalm-type AliasType = string|array{
 *     alias: string,
 *     public?: bool,
 *     deprecated?: DeprecationType,
 * }
 * @psalm-type PrototypeType = array{
 *     resource: string,
 *     namespace?: string,
 *     exclude?: string|list<string>,
 *     parent?: string,
 *     shared?: bool,
 *     lazy?: bool|string,
 *     public?: bool,
 *     abstract?: bool,
 *     deprecated?: DeprecationType,
 *     factory?: CallbackType,
 *     arguments?: ArgumentsType,
 *     properties?: array<string, mixed>,
 *     configurator?: CallbackType,
 *     calls?: list<CallType>,
 *     tags?: TagsType,
 *     resource_tags?: TagsType,
 *     autowire?: bool,
 *     autoconfigure?: bool,
 *     bind?: array<string, mixed>,
 *     constructor?: string,
 * }
 * @psalm-type StackType = array{
 *     stack: list<DefinitionType|AliasType|PrototypeType|array<class-string, ArgumentsType|null>>,
 *     public?: bool,
 *     deprecated?: DeprecationType,
 *     decorates?: string,
 *     decorates_tag?: string,
 *     decoration_within?: string|list<string>,
 *     decoration_around?: string|list<string>,
 *     decoration_inner_name?: string,
 *     decoration_priority?: int,
 *     decoration_on_invalid?: 'exception'|'ignore'|null,
 * }
 * @psalm-type ServicesConfig = array{
 *     _defaults?: DefaultsType,
 *     _instanceof?: array<class-string, InstanceofType>,
 *     ...<string, DefinitionType|AliasType|PrototypeType|StackType|ArgumentsType|null>
 * }
 * @psalm-type ExtensionType = array<mixed>|scalar|\UnitEnum|Param|null
 * @psalm-type RouterConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: false
 *     resource?: scalar|Param|null, // Default: null
 *     type?: scalar|Param|null,
 *     default_uri?: scalar|Param|null, // The default URI used to generate URLs in a non-HTTP context. // Default: null
 *     http_port?: scalar|Param|null, // Default: 80
 *     https_port?: scalar|Param|null, // Default: 443
 *     strict_requirements?: scalar|Param|null, // Set to true to throw an exception when a parameter does not match the requirements. Set to false to disable exceptions when a parameter does not match the requirements (and return null instead). Set to null to disable parameter checks against requirements. Defaults to true in debug mode and to null otherwise.
 *     utf8?: bool|Param, // Resolved at compile time // Default: true
 * }
 * @psalm-type CacheConfig = array{
 *     prefix_seed?: scalar|Param|null, // Used to namespace cache keys when using several apps with the same shared backend. // Resolved at compile time // Default: "_%kernel.project_dir%.%kernel.container_class%"
 *     app?: scalar|Param|null, // App related cache pools configuration. Cannot be combined with "default_provider". // Resolved at compile time // Default: "cache.adapter.filesystem"
 *     system?: scalar|Param|null, // System related cache pools configuration. // Resolved at compile time // Default: "cache.adapter.system"
 *     directory?: scalar|Param|null, // Default: "%kernel.share_dir%/pools/app"
 *     default_provider?: scalar|Param|null, // DSN of the backend to use for "cache.app"; the adapter is deduced from it. Replaces "app", which cannot be set alongside it.
 *     default_psr6_provider?: scalar|Param|null,
 *     default_redis_provider?: scalar|Param|null, // Default: "redis://localhost"
 *     default_valkey_provider?: scalar|Param|null, // Default: "valkey://localhost"
 *     default_memcached_provider?: scalar|Param|null, // Default: "memcached://localhost"
 *     default_doctrine_dbal_provider?: scalar|Param|null, // Default: "database_connection"
 *     default_pdo_provider?: scalar|Param|null, // Default: null
 *     default_mongodb_provider?: scalar|Param|null, // Default: "mongodb://localhost/app"
 *     pools?: array<string, array{ // Default: []
 *         adapters?: Param|string|list<scalar|Param|null>,
 *         tags?: scalar|Param|null, // Resolved at compile time // Default: null
 *         public?: bool|Param, // Resolved at compile time // Default: false
 *         default_lifetime?: scalar|Param|null, // Default lifetime of the pool.
 *         provider?: scalar|Param|null, // Overwrite the setting from the default provider for this adapter.
 *         early_expiration_message_bus?: scalar|Param|null, // Resolved at compile time
 *         clearer?: scalar|Param|null, // Resolved at compile time
 *         marshaller?: scalar|Param|null, // The marshaller service to use for this pool. // Resolved at compile time
 *     }>,
 * }
 * @psalm-type AssetConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     strict_mode?: bool|Param, // Throw an exception if an entry is missing from the manifest.json. // Resolved at compile time // Default: false
 *     version_strategy?: scalar|Param|null, // Resolved at compile time // Default: null
 *     version?: scalar|Param|null, // Default: null
 *     version_format?: scalar|Param|null, // Default: "%%s?%%s"
 *     json_manifest_path?: scalar|Param|null, // Default: null
 *     base_path?: scalar|Param|null, // Default: ""
 *     base_urls?: Param|string|list<scalar|Param|null>,
 *     packages?: array<string, array{ // Default: []
 *         strict_mode?: bool|Param, // Throw an exception if an entry is missing from the manifest.json. // Resolved at compile time // Default: false
 *         version_strategy?: scalar|Param|null, // Resolved at compile time // Default: null
 *         version?: scalar|Param|null,
 *         version_format?: scalar|Param|null, // Default: null
 *         json_manifest_path?: scalar|Param|null, // Default: null
 *         base_path?: scalar|Param|null, // Default: ""
 *         base_urls?: Param|string|list<scalar|Param|null>,
 *     }>,
 * }
 * @psalm-type ValidationConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     enable_attributes?: bool|Param, // Resolved at compile time // Default: true
 *     static_method?: Param|string|list<scalar|Param|null>,
 *     translation_domain?: scalar|Param|null, // Default: "validators"
 *     email_validation_mode?: "html5"|"html5-allow-no-tld"|"strict"|Param, // Default: "html5"
 *     mapping?: array{
 *         paths?: list<scalar|Param|null>,
 *     },
 *     not_compromised_password?: bool|array{
 *         enabled?: bool|Param|null, // When disabled, compromised passwords will be accepted as valid. Defaults to false when "framework.test" is enabled, to true otherwise. // Resolved at compile time // Default: null
 *         endpoint?: scalar|Param|null, // API endpoint for the NotCompromisedPassword Validator. // Default: null
 *     },
 *     disable_translation?: bool|Param, // Resolved at compile time // Default: false
 *     property_metadata_existence_check?: bool|Param, // When enabled, validateProperty() and validatePropertyValue() throw an exception if no metadata is found for the given property. // Resolved at compile time // Default: false
 *     auto_mapping?: array<string, array{ // Default: []
 *         services?: list<scalar|Param|null>,
 *     }>,
 * }
 * @psalm-type TranslationConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     fallbacks?: Param|string|list<scalar|Param|null>,
 *     logging?: bool|Param, // Resolved at compile time // Default: false
 *     formatter?: scalar|Param|null, // Resolved at compile time // Default: "translator.formatter.default"
 *     cache_dir?: scalar|Param|null, // Default: "%kernel.cache_dir%/translations"
 *     default_path?: scalar|Param|null, // The default path used to load translations. // Resolved at compile time // Default: "%kernel.project_dir%/translations"
 *     paths?: list<scalar|Param|null>,
 *     pseudo_localization?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         accents?: bool|Param, // Default: true
 *         expansion_factor?: float|Param, // Default: 1.0
 *         brackets?: bool|Param, // Default: true
 *         parse_html?: bool|Param, // Default: false
 *         localizable_html_attributes?: list<scalar|Param|null>,
 *     },
 *     providers?: array<string, array{ // Default: []
 *         dsn?: scalar|Param|null,
 *         domains?: array<string, scalar|Param|null>,
 *         locales?: list<scalar|Param|null>,
 *     }>,
 *     globals?: array<string, Param|string|array{ // Default: []
 *         value?: mixed,
 *         message?: string|Param,
 *         parameters?: array<string, scalar|Param|null>,
 *         domain?: string|Param,
 *     }>,
 * }
 * @psalm-type HtmlSanitizerConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     sanitizers?: array<string, array{ // Default: []
 *         default_action?: "drop"|"block"|"allow"|Param, // Defines how the sanitizer must behave by default. // Resolved at compile time
 *         allow_safe_elements?: bool|Param, // Allows "safe" elements and attributes. // Resolved at compile time // Default: false
 *         allow_static_elements?: bool|Param, // Allows all static elements and attributes from the W3C Sanitizer API standard. // Resolved at compile time // Default: false
 *         allow_elements?: array<string, mixed>,
 *         block_elements?: Param|string|list<string|Param>,
 *         drop_elements?: Param|string|list<string|Param>,
 *         allow_attributes?: array<string, mixed>,
 *         drop_attributes?: array<string, mixed>,
 *         force_attributes?: array<string, array<string, string|Param>>,
 *         force_https_urls?: bool|Param, // Transforms URLs using the HTTP scheme to use the HTTPS scheme instead. // Default: false
 *         allowed_link_schemes?: Param|string|list<string|Param>,
 *         allowed_link_hosts?: Param|null|string|list<string|Param>,
 *         allow_relative_links?: bool|Param, // Allows relative URLs to be used in links href attributes. // Default: false
 *         allowed_media_schemes?: Param|string|list<string|Param>,
 *         allowed_media_hosts?: Param|null|string|list<string|Param>,
 *         allow_relative_medias?: bool|Param, // Allows relative URLs to be used in media source attributes (img, audio, video, ...). // Default: false
 *         with_attribute_sanitizers?: Param|string|list<string|Param>,
 *         without_attribute_sanitizers?: Param|string|list<string|Param>,
 *         max_input_length?: int|Param, // The maximum length allowed for the sanitized input. // Resolved at compile time // Default: 0
 *     }>,
 * }
 * @psalm-type TypeInfoConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     aliases?: array<string, scalar|Param|null>,
 * }
 * @psalm-type PropertyAccessConfig = bool|array{ // Property access configuration
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     magic_call?: bool|Param, // Resolved at compile time // Default: false
 *     magic_get?: bool|Param, // Resolved at compile time // Default: true
 *     magic_set?: bool|Param, // Resolved at compile time // Default: true
 *     throw_exception_on_invalid_index?: bool|Param, // Resolved at compile time // Default: false
 *     throw_exception_on_invalid_property_path?: bool|Param, // Resolved at compile time // Default: true
 *     wildcard_reads?: bool|Param, // Enables reading every element of a collection through a "[*]" wildcard. // Default: false
 * }
 * @psalm-type PropertyInfoConfig = bool|array{ // Property info configuration
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     with_constructor_extractor?: bool|Param, // Registers the constructor extractor. // Resolved at compile time // Default: true
 * }
 * @psalm-type AssetMapperConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     paths?: Param|string|array<string, scalar|Param|null>,
 *     excluded_patterns?: list<scalar|Param|null>,
 *     exclude_dotfiles?: bool|Param, // If true, any files starting with "." will be excluded from the asset mapper. // Default: true
 *     server?: bool|Param, // If true, a "dev server" will return the assets from the public directory (true in "debug" mode only by default). // Resolved at compile time // Default: "%kernel.debug%"
 *     public_prefix?: scalar|Param|null, // The public path where the assets will be written to (and served from when "server" is true). // Resolved at compile time // Default: "/assets/"
 *     metadata_dir?: scalar|Param|null, // The directory where "asset-map:compile" writes manifest.json, importmap.json and entrypoint.*.json. These files are read by PHP only, so they do not need to be exposed to the browser. // Default: null
 *     missing_import_mode?: "strict"|"warn"|"ignore"|Param|null, // Behavior if an asset cannot be found when imported from JavaScript or CSS files - e.g. "import './non-existent.js'". "strict" means an exception is thrown, "warn" means a warning is logged, "ignore" means the import is left as-is. Defaults to "strict" in debug mode and to "warn" otherwise. // Default: null
 *     extensions?: array<string, scalar|Param|null>,
 *     importmap_path?: scalar|Param|null, // The path of the importmap.php file. // Default: "%kernel.project_dir%/importmap.php"
 *     importmap_polyfill?: scalar|Param|null, // The importmap name that will be used to load the polyfill. Set to false to disable. // Default: "es-module-shims"
 *     importmap_entries?: "all"|"reachable"|Param, // Which entries end up in the rendered importmap: "all" of them, or only the ones "reachable" from the rendered entrypoints (their eager and lazy import chains) plus the polyfill. // Default: "all"
 *     importmap_script_attributes?: array<string, scalar|Param|null>,
 *     importmap_integrity_algorithms?: list<"sha256"|"sha384"|"sha512"|Param>,
 *     vendor_dir?: scalar|Param|null, // The directory to store JavaScript vendors. // Default: "%kernel.project_dir%/assets/vendor"
 *     minimum_release_age?: int|Param, // Minimum age in seconds a package version must have to be considered when checking for updates (0 disables the check). Enabling it makes update checks download the full npm metadata document, which is larger than the abbreviated one. // Default: 0
 *     precompress?: bool|array{ // Precompress assets with Brotli, Zstandard and gzip.
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         formats?: list<scalar|Param|null>,
 *         extensions?: list<scalar|Param|null>,
 *     },
 * }
 * @psalm-type HttpClientConfig = bool|array{
 *     enabled?: bool|Param, // Resolved at compile time // Default: true
 *     max_host_connections?: int|Param, // The maximum number of connections to a single host.
 *     recorder?: bool|array{ // Record HTTP exchanges into HAR files and replay them in tests (see RecorderHttpClient).
 *         enabled?: bool|Param|null, // Defaults to true when "framework.test" is enabled, to false otherwise. // Resolved at compile time // Default: null
 *         redactor?: scalar|Param|null, // Service id of a RedactorInterface; when set, "redact" and "redact_except" are ignored. // Resolved at compile time // Default: null
 *         redact?: list<scalar|Param|null>,
 *         redact_except?: list<scalar|Param|null>,
 *     },
 *     default_options?: array{
 *         vars?: array<string, mixed>,
 *         headers?: array<string, mixed>,
 *         max_redirects?: int|Param, // The maximum number of redirects to follow.
 *         http_version?: scalar|Param|null, // The default HTTP version, typically 1.1 or 2.0, leave to null for the best version.
 *         resolve?: array<string, scalar|Param|null>,
 *         proxy?: scalar|Param|null, // The URL of the proxy to pass requests through or null for automatic detection.
 *         no_proxy?: scalar|Param|null, // A comma separated list of hosts that do not require a proxy to be reached.
 *         timeout?: float|Param, // The idle timeout, defaults to the "default_socket_timeout" ini parameter.
 *         max_duration?: float|Param, // The maximum execution time for the request+response as a whole.
 *         max_connect_duration?: float|Param, // The maximum duration allowed for DNS + TCP + TLS connection; a value lower than or equal to 0 means unlimited.
 *         bindto?: scalar|Param|null, // A network interface name, IP address, a host name or a UNIX socket to bind to.
 *         verify_peer?: bool|Param, // Indicates if the peer should be verified in a TLS context.
 *         verify_host?: bool|Param, // Indicates if the host should exist as a certificate common name.
 *         cafile?: scalar|Param|null, // A certificate authority file.
 *         capath?: scalar|Param|null, // A directory that contains multiple certificate authority files.
 *         local_cert?: scalar|Param|null, // A PEM formatted certificate file.
 *         local_pk?: scalar|Param|null, // A private key file.
 *         passphrase?: scalar|Param|null, // The passphrase used to encrypt the "local_pk" file.
 *         ciphers?: scalar|Param|null, // A list of TLS ciphers separated by colons, commas or spaces (e.g. "RC3-SHA:TLS13-AES-128-GCM-SHA256"...).
 *         peer_fingerprint?: array{ // Associative array: hashing algorithm => hash(es).
 *             sha1?: mixed,
 *             pin-sha256?: mixed,
 *             md5?: mixed,
 *         },
 *         crypto_method?: scalar|Param|null, // The minimum version of TLS to accept; must be one of STREAM_CRYPTO_METHOD_TLSv*_CLIENT constants.
 *         extra?: array<string, mixed>,
 *         rate_limiter?: scalar|Param|null, // Rate limiter name to use for throttling requests. // Resolved at compile time // Default: null
 *         caching?: bool|array{ // Caching configuration.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             cache_pool?: string|Param, // The taggable cache pool to use for storing the responses. // Resolved at compile time // Default: "cache.http_client"
 *             shared?: bool|Param, // Indicates whether the cache is shared (public) or private. // Default: true
 *             max_ttl?: int|Param, // The maximum TTL (in seconds) allowed for cached responses. // Default: 86400
 *         },
 *         retry_failed?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             base_uris?: Param|string|list<string|Param>,
 *             retry_strategy?: scalar|Param|null, // service id to override the retry strategy. // Resolved at compile time // Default: null
 *             http_codes?: Param|int|string|array<string, array{ // Default: []
 *                 code?: int|Param,
 *                 methods?: Param|string|list<string|Param>,
 *             }>,
 *             max_retries?: int|Param, // Default: 3
 *             delay?: int|Param, // Time in ms to delay (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, delay will grow exponentially for each retry: delay * (multiple ^ retries). // Default: 2
 *             max_delay?: int|Param, // Max time in ms that a retry should ever be delayed (0 = infinite). // Default: 0
 *             jitter?: float|Param, // Randomness in percent (between 0 and 1) to apply to the delay. // Default: 0.1
 *         },
 *     },
 *     mock_response_factory?: scalar|Param|null, // `true` to always return empty 200 responses, or the id of the service to use to generate mock responses - which should be either an invokable or an iterable. // Resolved at compile time
 *     scoped_clients?: array<string, Param|string|array{ // Default: []
 *         scope?: scalar|Param|null, // The regular expression that the request URL must match before adding the other options. When none is provided, the base URI is used instead. The regular expression should end with a "/", for example "https://api\.github\.com/", so that it doesn't match other hosts.
 *         base_uri?: scalar|Param|null, // The URI to resolve relative URLs, following rules in RFC 3985, section 2.
 *         auth_basic?: scalar|Param|null, // An HTTP Basic authentication "username:password".
 *         auth_bearer?: scalar|Param|null, // A token enabling HTTP Bearer authorization.
 *         auth_ntlm?: scalar|Param|null, // A "username:password" pair to use Microsoft NTLM authentication (requires the cURL extension).
 *         query?: array<string, scalar|Param|null>,
 *         mock_response_factory?: scalar|Param|null, // `true` to always return empty 200 responses, `false` to disable mocking, or the id of the service to use to generate mock responses (invokable or iterable). // Resolved at compile time
 *         headers?: array<string, mixed>,
 *         max_redirects?: int|Param, // The maximum number of redirects to follow.
 *         http_version?: scalar|Param|null, // The default HTTP version, typically 1.1 or 2.0, leave to null for the best version.
 *         resolve?: array<string, scalar|Param|null>,
 *         proxy?: scalar|Param|null, // The URL of the proxy to pass requests through or null for automatic detection.
 *         no_proxy?: scalar|Param|null, // A comma separated list of hosts that do not require a proxy to be reached.
 *         timeout?: float|Param, // The idle timeout, defaults to the "default_socket_timeout" ini parameter.
 *         max_duration?: float|Param, // The maximum execution time for the request+response as a whole.
 *         max_connect_duration?: float|Param, // The maximum duration allowed for DNS + TCP + TLS connection; a value lower than or equal to 0 means unlimited.
 *         bindto?: scalar|Param|null, // A network interface name, IP address, a host name or a UNIX socket to bind to.
 *         verify_peer?: bool|Param, // Indicates if the peer should be verified in a TLS context.
 *         verify_host?: bool|Param, // Indicates if the host should exist as a certificate common name.
 *         cafile?: scalar|Param|null, // A certificate authority file.
 *         capath?: scalar|Param|null, // A directory that contains multiple certificate authority files.
 *         local_cert?: scalar|Param|null, // A PEM formatted certificate file.
 *         local_pk?: scalar|Param|null, // A private key file.
 *         passphrase?: scalar|Param|null, // The passphrase used to encrypt the "local_pk" file.
 *         ciphers?: scalar|Param|null, // A list of TLS ciphers separated by colons, commas or spaces (e.g. "RC3-SHA:TLS13-AES-128-GCM-SHA256"...).
 *         peer_fingerprint?: array{ // Associative array: hashing algorithm => hash(es).
 *             sha1?: mixed,
 *             pin-sha256?: mixed,
 *             md5?: mixed,
 *         },
 *         crypto_method?: scalar|Param|null, // The minimum version of TLS to accept; must be one of STREAM_CRYPTO_METHOD_TLSv*_CLIENT constants.
 *         extra?: array<string, mixed>,
 *         rate_limiter?: scalar|Param|null, // Rate limiter name to use for throttling requests. // Resolved at compile time // Default: null
 *         caching?: bool|array{ // Caching configuration.
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             cache_pool?: string|Param, // The taggable cache pool to use for storing the responses. // Resolved at compile time // Default: "cache.http_client"
 *             shared?: bool|Param, // Indicates whether the cache is shared (public) or private. // Default: true
 *             max_ttl?: int|Param, // The maximum TTL (in seconds) allowed for cached responses. // Default: 86400
 *         },
 *         retry_failed?: bool|array{
 *             enabled?: bool|Param, // Resolved at compile time // Default: false
 *             base_uris?: Param|string|list<string|Param>,
 *             retry_strategy?: scalar|Param|null, // service id to override the retry strategy. // Resolved at compile time // Default: null
 *             http_codes?: Param|int|string|array<string, array{ // Default: []
 *                 code?: int|Param,
 *                 methods?: Param|string|list<string|Param>,
 *             }>,
 *             max_retries?: int|Param, // Default: 3
 *             delay?: int|Param, // Time in ms to delay (or the initial value when multiplier is used). // Default: 1000
 *             multiplier?: float|Param, // If greater than 1, delay will grow exponentially for each retry: delay * (multiple ^ retries). // Default: 2
 *             max_delay?: int|Param, // Max time in ms that a retry should ever be delayed (0 = infinite). // Default: 0
 *             jitter?: float|Param, // Randomness in percent (between 0 and 1) to apply to the delay. // Default: 0.1
 *         },
 *     }>,
 * }
 * @psalm-type FrameworkConfig = array{
 *     secret?: scalar|Param|null, // A secret that must not change. The options that sign data default to it and take a list of secrets to rotate theirs.
 *     http_method_override?: bool|Param, // Set true to enable support for the '_method' request parameter to determine the intended HTTP method on POST requests. // Resolved at compile time // Default: false
 *     allowed_http_method_override?: null|list<string|Param>,
 *     trust_x_sendfile_type_header?: scalar|Param|null, // Set true to enable support for xsendfile in binary file responses. // Default: "%env(bool:default::SYMFONY_TRUST_X_SENDFILE_TYPE_HEADER)%"
 *     ide?: scalar|Param|null, // Deprecated: Setting the "framework.ide.ide" configuration option is deprecated, use the "SYMFONY_IDE" env var instead. // Default: null
 *     test?: bool|Param, // Resolved at compile time
 *     default_locale?: scalar|Param|null, // Default: "en"
 *     set_locale_from_accept_language?: bool|Param, // Whether to use the Accept-Language HTTP header to set the Request locale (only when the "_locale" request attribute is not passed). // Default: false
 *     set_content_language_from_locale?: bool|Param, // Whether to set the Content-Language HTTP header on the Response using the Request locale. // Default: false
 *     enabled_locales?: list<scalar|Param|null>,
 *     trusted_hosts?: Param|string|list<scalar|Param|null>,
 *     trusted_proxies?: mixed, // Default: ["%env(default::SYMFONY_TRUSTED_PROXIES)%"]
 *     trusted_headers?: Param|string|list<scalar|Param|null>,
 *     error_controller?: scalar|Param|null, // Default: "error_controller"
 *     handle_all_throwables?: bool|Param, // HttpKernel will handle all kinds of \Throwable. // Default: true
 *     csrf_protection?: bool|array{
 *         enabled?: scalar|Param|null, // Resolved at compile time // Default: null
 *         stateless_token_ids?: list<scalar|Param|null>,
 *         check_header?: scalar|Param|null, // Whether to check the CSRF token in a header in addition to a cookie when using stateless protection. // Default: false
 *         cookie_name?: scalar|Param|null, // The name of the cookie to use when using stateless protection. // Default: "csrf-token"
 *     },
 *     form?: bool|array{ // Form configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *         csrf_protection?: bool|array{
 *             enabled?: scalar|Param|null, // Resolved at compile time // Default: null
 *             token_id?: scalar|Param|null, // Default: null
 *             field_name?: scalar|Param|null, // Default: "_token"
 *             field_attr?: array<string, scalar|Param|null>,
 *         },
 *     },
 *     http_cache?: bool|array{ // HTTP cache configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         debug?: bool|Param, // Default: "%kernel.debug%"
 *         trace_level?: "none"|"short"|"full"|Param,
 *         trace_header?: scalar|Param|null,
 *         cache_status?: scalar|Param|null, // Enables the RFC 9211 "Cache-Status" response header and names this cache in it, e.g. "Symfony". No header is added when null.
 *         default_ttl?: int|Param,
 *         private_headers?: list<scalar|Param|null>,
 *         skip_response_headers?: list<scalar|Param|null>,
 *         allow_reload?: bool|Param,
 *         allow_revalidate?: bool|Param,
 *         stale_while_revalidate?: int|Param,
 *         stale_if_error?: int|Param,
 *         terminate_on_cache_hit?: bool|Param, // Deprecated: Setting the "framework.http_cache.terminate_on_cache_hit.terminate_on_cache_hit" configuration option is deprecated. It will be removed in version 9.0.
 *     },
 *     esi?: bool|array{ // ESI configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     ssi?: bool|array{ // SSI configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     fragments?: bool|array{ // Fragments configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         hinclude_default_template?: scalar|Param|null, // Deprecated: Setting the "framework.fragments.hinclude_default_template.hinclude_default_template" configuration option is deprecated. It will be removed in version 9.0. // Default: null
 *         path?: scalar|Param|null, // Default: "/_fragment"
 *     },
 *     uri_signer?: array{ // URI signer configuration
 *         secret?: Param|string|list<scalar|Param|null>,
 *         expiration?: int|Param, // Default expiration of signed URIs, in seconds. // Default: null
 *     },
 *     profiler?: bool|array{ // Profiler configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         collect?: bool|Param, // Default: true
 *         collect_parameter?: scalar|Param|null, // The name of the parameter to use to enable or disable collection on a per request basis. // Default: null
 *         only_exceptions?: bool|Param, // Default: false
 *         only_main_requests?: bool|Param, // Default: false
 *         excluded_paths?: Param|string|list<scalar|Param|null>,
 *         excluded_http_codes?: Param|int|string|list<Param|string|list<scalar|Param|null>>,
 *         dsn?: scalar|Param|null, // Resolved at compile time // Default: "file:%kernel.cache_dir%/profiler"
 *         collect_serializer_data?: true|Param, // Deprecated: Setting the "framework.profiler.collect_serializer_data.collect_serializer_data" configuration option is deprecated. It will be removed in version 9.0. // Default: true
 *     },
 *     workflows?: mixed,
 *     router?: RouterConfig,
 *     assets?: AssetConfig,
 *     asset_mapper?: AssetMapperConfig,
 *     translator?: TranslationConfig,
 *     validation?: ValidationConfig,
 *     serializer?: mixed,
 *     property_access?: PropertyAccessConfig,
 *     type_info?: TypeInfoConfig,
 *     property_info?: PropertyInfoConfig,
 *     cache?: CacheConfig,
 *     web_link?: mixed,
 *     lock?: mixed,
 *     semaphore?: mixed,
 *     messenger?: mixed,
 *     scheduler?: mixed,
 *     http_client?: HttpClientConfig,
 *     mailer?: mixed,
 *     notifier?: mixed,
 *     rate_limiter?: mixed,
 *     uid?: mixed,
 *     html_sanitizer?: HtmlSanitizerConfig,
 *     webhook?: mixed,
 *     remote_event?: mixed,
 *     json_streamer?: mixed,
 *     session?: bool|array{ // Session configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         storage_factory_id?: scalar|Param|null, // Defaults to "session.storage.factory.mock_file" when "framework.test" is true, to "session.storage.factory.native" otherwise. // Resolved at compile time // Default: null
 *         handler_id?: scalar|Param|null, // Defaults to using the native session handler, or to the native *file* session handler if "save_path" is not null.
 *         name?: scalar|Param|null,
 *         cookie_lifetime?: scalar|Param|null,
 *         cookie_path?: scalar|Param|null,
 *         cookie_domain?: scalar|Param|null,
 *         cookie_secure?: true|false|"auto"|Param, // Resolved at compile time // Default: "auto"
 *         cookie_httponly?: bool|Param, // Default: true
 *         cookie_samesite?: null|"lax"|"strict"|"none"|Param, // Default: "lax"
 *         use_cookies?: bool|Param,
 *         gc_divisor?: scalar|Param|null,
 *         gc_probability?: scalar|Param|null,
 *         gc_maxlifetime?: scalar|Param|null,
 *         save_path?: scalar|Param|null, // Defaults to "%kernel.share_dir%/sessions" if the "handler_id" option is not null.
 *         metadata_update_threshold?: int|Param, // Seconds to wait between 2 session metadata updates. // Default: 0
 *         isolate_attributes?: bool|Param, // Whether to deep-clone the values read from and passed to session attributes, so that only values passed to set() are saved. // Default: false
 *     },
 *     request?: bool|array{ // Request configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         formats?: array<string, Param|string|list<scalar|Param|null>>,
 *         serializer?: scalar|Param|null, // Service id of the serializer that maps request payloads and query strings to controller arguments with #[MapRequestPayload] and #[MapQueryString], e.g. "serializer.api" for the named serializer "api". // Resolved at compile time // Default: null
 *     },
 *     response?: array{ // Response configuration
 *         serializer?: scalar|Param|null, // Service id of the serializer that serializes the values returned by controllers with #[Serialize], e.g. "serializer.api" for the named serializer "api". // Resolved at compile time // Default: null
 *     },
 *     php_errors?: array{ // PHP errors handling configuration
 *         log?: mixed, // Use the application logger instead of the PHP logger for logging PHP errors. // Resolved at compile time // Default: true
 *         throw?: bool|Param|null, // Throw PHP errors as \ErrorException instances. Enabled by default when debug is enabled. // Resolved at compile time // Default: null
 *     },
 *     exceptions?: array<string, array{ // Default: []
 *         log_level?: scalar|Param|null, // The level of log message. Null to let Symfony decide. // Default: null
 *         status_code?: scalar|Param|null, // The status code of the response. Null or 0 to let Symfony decide. // Default: null
 *         log_channel?: scalar|Param|null, // The channel of log message. Null to let Symfony decide. // Resolved at compile time // Default: null
 *     }>,
 *     disallow_search_engine_index?: bool|Param|null, // Enabled by default when debug is enabled. // Resolved at compile time // Default: null
 *     secrets?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *         vault_directory?: scalar|Param|null, // Default: "%kernel.project_dir%/config/secrets/%kernel.runtime_environment%"
 *         local_dotenv_file?: scalar|Param|null, // Resolved at compile time // Default: "%kernel.project_dir%/.env.%kernel.environment%.local"
 *         decryption_env_var?: scalar|Param|null, // Resolved at compile time // Default: "base64:default::SYMFONY_DECRYPTION_SECRET"
 *     },
 * }
 * @psalm-type TwigConfig = array{
 *     form_themes?: list<scalar|Param|null>,
 *     globals?: array<string, array{ // Default: []
 *         id?: scalar|Param|null, // Resolved at compile time
 *         type?: scalar|Param|null, // Resolved at compile time
 *         value?: mixed,
 *         ...<string, mixed>
 *     }>,
 *     autoescape_service?: scalar|Param|null, // Resolved at compile time // Default: null
 *     autoescape_service_method?: scalar|Param|null, // Default: null
 *     cache?: scalar|Param|null, // Resolved at compile time // Default: true
 *     charset?: scalar|Param|null, // Default: "%kernel.charset%"
 *     debug?: bool|Param, // Resolved at compile time // Default: "%kernel.debug%"
 *     strict_variables?: bool|Param, // Default: "%kernel.debug%"
 *     auto_reload?: scalar|Param|null, // Resolved at compile time
 *     optimizations?: int|Param,
 *     default_path?: scalar|Param|null, // The default path used to load templates. // Resolved at compile time // Default: "%kernel.project_dir%/templates"
 *     file_name_pattern?: Param|string|list<scalar|Param|null>,
 *     paths?: array<string, mixed>,
 *     date?: array{ // The default format options used by the date filter.
 *         format?: scalar|Param|null, // Default: "F j, Y H:i"
 *         interval_format?: scalar|Param|null, // Default: "%d days"
 *         timezone?: scalar|Param|null, // The timezone used when formatting dates, when set to null, the timezone returned by date_default_timezone_get() is used. // Default: null
 *     },
 *     number_format?: array{ // The default format options for the number_format filter.
 *         decimals?: int|Param, // Default: 0
 *         decimal_point?: scalar|Param|null, // Default: "."
 *         thousands_separator?: scalar|Param|null, // Default: ","
 *     },
 *     mailer?: array{
 *         html_to_text_converter?: scalar|Param|null, // A service implementing the "Symfony\Component\Mime\HtmlToTextConverter\HtmlToTextConverterInterface". // Resolved at compile time // Default: null
 *     },
 * }
 * @psalm-type PentatrionViteConfig = array{
 *     public_directory?: scalar|Param|null, // Default: "public"
 *     build_directory?: scalar|Param|null, // we only need build_directory to locate entrypoints.json file, it's the "base" vite config parameter without slashes. // Default: "build"
 *     proxy_origin?: scalar|Param|null, // Allows to use different origin for asset proxy, eg. http://host.docker.internal:5173 // Default: null
 *     absolute_url?: bool|Param, // Prepend the rendered link and script tags with an absolute URL. // Default: false
 *     throw_on_missing_entry?: scalar|Param|null, // Throw exception when entry is not present in the entrypoints file // Default: false
 *     throw_on_missing_asset?: scalar|Param|null, // Throw exception when asset is not present in the manifest file // Default: true
 *     cache?: bool|Param, // Enable caching of the entry point file(s) // Default: false
 *     preload?: "none"|"link-tag"|"link-header"|Param, // preload all rendered script and link tags automatically via the http2 Link header. (symfony/web-link is required) Instead <link rel="modulepreload"> will be used. // Default: "link-tag"
 *     crossorigin?: false|true|"anonymous"|"use-credentials"|Param, // crossorigin value, can be false, true (default), anonymous (same as true) or use-credentials // Default: true
 *     script_attributes?: list<scalar|Param|null>,
 *     link_attributes?: list<scalar|Param|null>,
 *     preload_attributes?: list<scalar|Param|null>,
 *     default_build?: scalar|Param|null, // Deprecated: The "default_build" option is deprecated. Use "default_config" instead. // Default: null
 *     builds?: array<string, array{ // Default: []
 *         build_directory?: scalar|Param|null, // Default: "build"
 *         script_attributes?: list<scalar|Param|null>,
 *         link_attributes?: list<scalar|Param|null>,
 *         preload_attributes?: list<scalar|Param|null>,
 *     }>,
 *     default_config?: scalar|Param|null, // Default: null
 *     configs?: array<string, array{ // Default: []
 *         build_directory?: scalar|Param|null, // Default: "build"
 *         script_attributes?: list<scalar|Param|null>,
 *         link_attributes?: list<scalar|Param|null>,
 *         preload_attributes?: list<scalar|Param|null>,
 *     }>,
 * }
 * @psalm-type SensiolabsTypescriptConfig = array{
 *     source_dir?: list<scalar|Param|null>,
 *     binary_download_dir?: scalar|Param|null, // The directory where the SWC binary will be downloaded // Default: "%kernel.project_dir%/var"
 *     swc_binary?: scalar|Param|null, // The SWC binary to use // Default: null
 *     swc_config_file?: scalar|Param|null, // Path to .swcrc configuration file to use // Default: "%kernel.project_dir%/.swcrc"
 *     swc_version?: scalar|Param|null, // The SWC version to use // Default: "v1.3.92"
 * }
 * @psalm-type DebugConfig = array{
 *     max_items?: int|Param, // Max number of displayed items past the first level, -1 means no limit. // Default: 2500
 *     min_depth?: int|Param, // Minimum tree depth to clone all the items, 1 is default. // Default: 1
 *     max_string_length?: int|Param, // Max length of displayed strings, -1 means no limit. // Default: -1
 *     dump_destination?: scalar|Param|null, // A stream URL where dumps should be written to. // Resolved at compile time // Default: null
 *     theme?: "dark"|"light"|Param, // Changes the color of the dump() output when rendered directly on the templating. "dark" (default) or "light". // Default: "dark"
 * }
 * @psalm-type WebProfilerConfig = array{
 *     toolbar?: bool|array{ // Profiler toolbar configuration
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *         ajax_replace?: bool|Param, // Replace toolbar on AJAX requests // Default: false
 *     },
 *     intercept_redirects?: bool|Param, // Resolved at compile time // Default: false
 *     excluded_ajax_paths?: scalar|Param|null, // Default: "^/((index|app(_[\\w]+)?)\\.php/)?_wdt"
 * }
 * @psalm-type NowoHotReloadConfig = array{
 *     enabled?: bool|Param, // Master switch. When false, nothing is injected even if FRANKENPHP_HOT_RELOAD is set. // Default: true
 *     auto_inject?: bool|Param, // When true, HotReloadResponseSubscriber injects assets into HTML responses. // Default: true
 *     ignore_path_prefixes?: list<scalar|Param|null>,
 *     client_mode?: "cdn"|"visibility"|"shared_worker"|"always"|Param, // Browser Mercure client strategy: cdn (default ESM), visibility (SSE while tab visible), shared_worker (one SSE for all tabs), always (SSE per tab). // Default: "cdn"
 *     require_frankenphp_env?: bool|Param, // When true (default), inject only if FRANKENPHP_HOT_RELOAD is set or mercure_url is configured. // Default: true
 *     allow_production?: bool|Param, // When false (default), enabling this bundle in the prod environment raises InvalidConfigurationException. // Default: false
 *     mercure_url?: scalar|Param|null, // Optional Mercure hub URL. When null, uses $_SERVER['FRANKENPHP_HOT_RELOAD'] when present. // Default: null
 *     idiomorph?: bool|Param, // When true, include Idiomorph for DOM morphing instead of a full page reload. // Default: true
 *     idiomorph_script_url?: scalar|Param|null, // URL of the Idiomorph script (classic script tag). Prefer a version-pinned CDN URL. // Default: "https://cdn.jsdelivr.net/npm/idiomorph@0.7.4"
 *     hot_reload_script_url?: scalar|Param|null, // URL of the frankenphp-hot-reload ESM module. Prefer a version-pinned CDN URL. // Default: "https://cdn.jsdelivr.net/npm/frankenphp-hot-reload@1.0.1/+esm"
 *     preserve_selectors?: list<scalar|Param|null>,
 *     preserve_observe?: bool|Param, // When true, the preserve boot script also uses MutationObserver for late-injected toolbar nodes. // Default: true
 *     csp_nonce_request_attribute?: scalar|Param|null, // Request attribute name that holds the CSP nonce (e.g. "_csp_nonce"). Applied to the inline preserve boot script. // Default: null
 *     csp_augment_script_src?: bool|Param, // When true, append CDN hosts to an existing Content-Security-Policy script-src on the response after injection. // Default: true
 *     csp_script_src_hosts?: list<scalar|Param|null>,
 * }
 * @psalm-type NowoTwigInspectorConfig = array{
 *     enabled_extensions?: list<scalar|Param|null>,
 *     excluded_templates?: list<scalar|Param|null>,
 *     excluded_blocks?: list<scalar|Param|null>,
 *     enable_metrics?: bool|Param, // Enable collection of template usage metrics in DataCollector // Default: true
 *     inject_on_sub_requests?: bool|Param, // When true, inject comments also during sub-requests (e.g. when main content is rendered as fragment). Enable if all templates show "sub-request" and none get inspected. // Default: false
 *     cookie_name?: scalar|Param|null, // Name of the cookie used to enable/disable the inspector // Default: "twig_inspector_is_active"
 *     max_injection_depth?: int|Param, // Maximum nesting depth for comment injection (0 = unlimited). Reduces overhead on very deep template trees. // Default: 0
 *     excluded_templates_regex?: list<scalar|Param|null>,
 *     excluded_templates_prefixes?: list<scalar|Param|null>,
 *     excluded_blocks_regex?: list<scalar|Param|null>,
 *     overlay_theme?: scalar|Param|null, // Overlay theme: "light", "dark", or "auto" (follow system preference). // Default: "light"
 *     overlay_compact?: bool|Param, // Use compact tooltip style for the overlay. // Default: false
 *     reduced_motion?: bool|Param, // Respect reduced motion (accessibility). When true or system prefers-reduced-motion, animations are minimized. // Default: false
 *     keyboard_shortcut?: scalar|Param|null, // Keyboard shortcut to toggle inspector (e.g. "Ctrl+Shift+T"). Empty to disable. // Default: "Ctrl+Shift+T"
 * }
 * @psalm-type StimulusConfig = array{
 *     controller_paths?: list<scalar|Param|null>,
 *     controllers_json?: scalar|Param|null, // Default: "%kernel.project_dir%/assets/controllers.json"
 * }
 * @psalm-type CropperjsConfig = array{
 *     driver?: "gd"|"imagick"|"vips"|Param, // The Intervention Image driver used for server-side cropping. // Default: "gd"
 *     driver_service?: scalar|Param|null, // Service id of a custom Intervention\Image\Interfaces\DriverInterface. When set, it takes precedence over "driver". // Default: null
 * }
 * @psalm-type A2lixTranslationFormConfig = array{
 *     locale_provider?: scalar|Param|null, // Set your own LocaleProvider service identifier if required // Default: "a2lix_translation_form.locale_provider.simple_locale_provider"
 *     default_locale?: scalar|Param|null, // Set your own default locale if different from the default framework.default_locale. eg: en // Default: null
 *     enabled_locales?: list<scalar|Param|null>,
 *     required_locales?: list<scalar|Param|null>,
 *     templating?: scalar|Param|null, // Set your own template path if required // Default: "@A2lixTranslationForm/native_layout.html.twig"
 * }
 * @psalm-type NowoFormKitConfig = array{
 *     type_map?: array<string, scalar|Param|null>,
 *     default_profile?: scalar|Param|null, // Name of the profile to use when no profile is specified (key in profiles) // Default: "default"
 *     convention_requires_translation?: bool|Param, // Global default for profiles.<name>.convention_requires_translation: only apply auto help / placeholder convention keys that exist in the translator catalogue. Requires a translator implementing TranslatorBagInterface (no effect otherwise). Default: false. // Default: false
 *     css_framework?: scalar|Param|null, // CSS framework for CssClassUtilities (column merge + class ordering): bootstrap, tailwind, foundation, none. // Default: "bootstrap"
 *     stateless_csrf?: array{ // Give selected (usually anonymous/public) form types a stateless CSRF token id so rendering them does not start a session. Off by default.
 *         enabled?: bool|Param, // Default: false
 *         token_id?: scalar|Param|null, // csrf_token_id default applied to the listed form types. Must be listed in framework.csrf_protection.stateless_token_ids. // Default: "submit"
 *         form_types?: list<scalar|Param|null>,
 *         register_stateless_token_id?: bool|Param, // Prepend token_id to framework.csrf_protection.stateless_token_ids (enables framework CSRF protection if it was not configured). // Default: true
 *     },
 *     accessibility?: array{ // Accessibility helpers applied by kit form type extensions.
 *         unlabelled_choice_aria_label?: bool|Param, // When true (default), non-expanded ChoiceType fields (and subtypes such as EntityType) rendered with label: false and no aria-label/aria-labelledby get aria-label from their translated help, else their placeholder. // Default: true
 *     },
 *     locale_tabs?: array{ // Locale tabs (2.13): the locale_tabs option, TranslatableMapType and the _locale_tabs include.
 *         locales?: list<scalar|Param|null>,
 *         default_locale?: scalar|Param|null, // Default language (marked and listed first). Null (default) = kernel.default_locale when it is one of the locales, else the first locale. // Default: null
 *         renderer?: "auto"|"ui_kit"|"native"|Param, // auto (default): the UiKit locale_tabs partial when nowo-tech/ui-kit-bundle 2.5+ is installed, else the neutral FormKit markup; native: always the neutral markup; ui_kit: same as auto (falls back to native without UiKit). // Default: "auto"
 *         form_theme?: bool|Param, // When true (default), registers @NowoFormKitBundle/form/locale_tabs_theme.html.twig in twig.form_themes (it only renders fields with locale_tabs). // Default: true
 *     },
 *     field_widgets?: array{ // Field widgets (2.22): the choice_cards (ChoiceType), switch (CheckboxType) and char_counter (TextType) options.
 *         form_theme?: bool|Param, // When true (default), registers @NowoFormKitBundle/form/field_widgets_theme.html.twig in twig.form_themes (it only renders fields with choice_cards, switch or char_counter). // Default: true
 *     },
 *     twig?: array{ // Twig helpers shipped by the bundle (registered only when twig/twig is installed).
 *         csrf_action_form?: bool|Param, // When true (default), registers the csrf_action_form() Twig function (CSRF-only single-action POST forms). Set false if the host keeps its own function with that name. // Default: true
 *     },
 *     profiles?: array<string, array{ // Default: []
 *         alias?: scalar|Param|null, // Alias for this profile (e.g. for reference in form types)
 *         translation_domain?: scalar|Param|null, // Default: "messages"
 *         auto_placeholder?: bool|Param, // When true (default), unset placeholders become {form}.{field}.placeholder translation keys. Set false for kits that only set explicit labels. // Default: true
 *         auto_help?: bool|Param, // When true (default), unset help becomes {form}.{field}.help translation keys. Set false to avoid raw missing-help keys in the UI. // Default: true
 *         convention_requires_translation?: bool|Param|null, // When true, the auto help / placeholder convention keys are only applied if the key exists in the translator catalogue (current locale + fallbacks) for the field's translation domain. Never affects labels. Null (default) inherits the root convention_requires_translation. // Default: null
 *         required_label_suffix?: scalar|Param|null, // Appended to the label when the field is required (e.g. " *"). Empty or null to disable. // Default: null
 *         help_attr?: array<string, scalar|Param|null>,
 *         css_framework?: scalar|Param|null, // CSS framework of this profile's form theme chrome (2.13; static_blocks checkbox_row): bootstrap adds form-check / form-check-input / form-check-label and the mb-3 row fallback. Null (default) = the root css_framework. // Default: null
 *         help_modal?: array{ // Default help modal configuration (used when the field option "help_modal" is enabled).
 *             framework?: scalar|Param|null, // Modal framework to use when opening from frontend. // Default: "bootstrap5"
 *             icon_html?: scalar|Param|null, // HTML snippet inserted next to the label to trigger the help modal (fallback when ux_icon is not used or UX Icons is unavailable). // Default: "<span class=\"nowo-help-modal-icon\" aria-hidden=\"true\">?</span>"
 *             ux_icon?: scalar|Param|null, // Optional. Symfony UX Icons name (e.g. lucide:circle-help). Requires symfony/ux-icons; when set and IconRendererInterface is available, overrides icon_html. // Default: null
 *             ux_icon_attributes?: array<string, scalar|Param|null>,
 *             trigger_class?: scalar|Param|null, // CSS classes for the clickable trigger wrapper (after label text and required suffix). Default: circle button style. // Default: "nowo-help-modal-trigger nowo-help-modal-trigger--circle"
 *         },
 *         defaults?: array{
 *             attr?: array<string, scalar|Param|null>,
 *             row_attr?: array<string, scalar|Param|null>,
 *             help_attr?: array<string, scalar|Param|null>,
 *             label?: scalar|Param|null, // Default label for every field (e.g. false to suppress). When set, overrides the {form}.{field}.label convention.
 *             placeholder?: scalar|Param|null, // Default placeholder for every field (e.g. false to suppress). When set, overrides auto_placeholder convention.
 *             help?: scalar|Param|null, // Default help for every field (e.g. false to suppress). When set, overrides auto_help convention.
 *             required?: bool|Param, // Default required flag for every field. Overridable via field_types, by_form, or PHP options.
 *         },
 *         field_types?: array<string, array{ // Default: []
 *             attr?: array<string, scalar|Param|null>,
 *             row_attr?: array<string, scalar|Param|null>,
 *             help_attr?: array<string, scalar|Param|null>,
 *             label?: scalar|Param|null,
 *             placeholder?: scalar|Param|null,
 *             help?: scalar|Param|null,
 *             required?: bool|Param, // Default required flag for this field type / field. Overridable by later cascade layers or PHP options.
 *             translation_domain?: scalar|Param|null,
 *             constraints?: list<mixed>,
 *         }>,
 *         constraint_message_convention?: bool|Param, // When true, constraints without an explicit "message" get key {form_snake}.{field_snake}.constraints.{ConstraintName} (put translations in the validators catalog). Default: false. // Default: false
 *         by_form?: array<string, array{ // Default: []
 *             defaults?: array{
 *                 attr?: array<string, scalar|Param|null>,
 *                 row_attr?: array<string, scalar|Param|null>,
 *                 help_attr?: array<string, scalar|Param|null>,
 *                 label?: scalar|Param|null, // Default label for every field (e.g. false to suppress). When set, overrides the {form}.{field}.label convention.
 *                 placeholder?: scalar|Param|null, // Default placeholder for every field (e.g. false to suppress). When set, overrides auto_placeholder convention.
 *                 help?: scalar|Param|null, // Default help for every field (e.g. false to suppress). When set, overrides auto_help convention.
 *                 required?: bool|Param, // Default required flag for every field. Overridable via field_types, by_form, or PHP options.
 *             },
 *             fields?: array<string, array{ // Default: []
 *                 attr?: array<string, scalar|Param|null>,
 *                 row_attr?: array<string, scalar|Param|null>,
 *                 help_attr?: array<string, scalar|Param|null>,
 *                 label?: scalar|Param|null,
 *                 placeholder?: scalar|Param|null,
 *                 help?: scalar|Param|null,
 *                 required?: bool|Param, // Default required flag for this field type / field. Overridable by later cascade layers or PHP options.
 *                 translation_domain?: scalar|Param|null,
 *                 constraints?: list<mixed>,
 *             }>,
 *         }>,
 *     }>,
 *     translation_domain?: scalar|Param|null, // (Legacy) Used when profiles is not set // Default: "messages"
 *     required_label_suffix?: scalar|Param|null, // (Legacy) Suffix for required field labels when profiles is not set // Default: null
 *     help_modal?: array{ // (Legacy) Default help modal configuration when profiles is not used.
 *         framework?: scalar|Param|null, // Default: "bootstrap5"
 *         icon_html?: scalar|Param|null, // Default: "<span class=\"nowo-help-modal-icon\" aria-hidden=\"true\">?</span>"
 *         ux_icon?: scalar|Param|null, // Default: null
 *         ux_icon_attributes?: array<string, scalar|Param|null>,
 *         trigger_class?: scalar|Param|null, // Default: "nowo-help-modal-trigger nowo-help-modal-trigger--circle"
 *     },
 *     defaults?: array{
 *         attr?: array<string, scalar|Param|null>,
 *         row_attr?: array<string, scalar|Param|null>,
 *         help_attr?: array<string, scalar|Param|null>,
 *         label?: scalar|Param|null, // Default label for every field (e.g. false to suppress). When set, overrides the {form}.{field}.label convention.
 *         placeholder?: scalar|Param|null, // Default placeholder for every field (e.g. false to suppress). When set, overrides auto_placeholder convention.
 *         help?: scalar|Param|null, // Default help for every field (e.g. false to suppress). When set, overrides auto_help convention.
 *         required?: bool|Param, // Default required flag for every field. Overridable via field_types, by_form, or PHP options.
 *     },
 *     field_types?: array<string, array{ // Default: []
 *         attr?: array<string, scalar|Param|null>,
 *         row_attr?: array<string, scalar|Param|null>,
 *         help_attr?: array<string, scalar|Param|null>,
 *         label?: scalar|Param|null,
 *         placeholder?: scalar|Param|null,
 *         help?: scalar|Param|null,
 *         required?: bool|Param, // Default required flag for this field type / field. Overridable by later cascade layers or PHP options.
 *         translation_domain?: scalar|Param|null,
 *         constraints?: list<mixed>,
 *     }>,
 *     constraint_message_convention?: bool|Param, // (Legacy) Used when profiles is not set // Default: false
 *     by_form?: array<string, array{ // Default: []
 *         defaults?: array{
 *             attr?: array<string, scalar|Param|null>,
 *             row_attr?: array<string, scalar|Param|null>,
 *             help_attr?: array<string, scalar|Param|null>,
 *             label?: scalar|Param|null, // Default label for every field (e.g. false to suppress). When set, overrides the {form}.{field}.label convention.
 *             placeholder?: scalar|Param|null, // Default placeholder for every field (e.g. false to suppress). When set, overrides auto_placeholder convention.
 *             help?: scalar|Param|null, // Default help for every field (e.g. false to suppress). When set, overrides auto_help convention.
 *             required?: bool|Param, // Default required flag for every field. Overridable via field_types, by_form, or PHP options.
 *         },
 *         fields?: array<string, array{ // Default: []
 *             attr?: array<string, scalar|Param|null>,
 *             row_attr?: array<string, scalar|Param|null>,
 *             help_attr?: array<string, scalar|Param|null>,
 *             label?: scalar|Param|null,
 *             placeholder?: scalar|Param|null,
 *             help?: scalar|Param|null,
 *             required?: bool|Param, // Default required flag for this field type / field. Overridable by later cascade layers or PHP options.
 *             translation_domain?: scalar|Param|null,
 *             constraints?: list<mixed>,
 *         }>,
 *     }>,
 *     ...<string, mixed>
 * }
 * @psalm-type NowoUiKitConfig = array{
 *     css_framework?: "bootstrap"|"bootstrap5"|"bootstrap4"|"tailwind"|"foundation"|"custom"|"tabler"|"none"|Param, // Host CSS stack: bootstrap5|bootstrap4|tailwind|foundation|custom|none|tabler (bootstrap alias → bootstrap5). // Default: "bootstrap5"
 *     icon_set?: "bootstrap-icons"|"tabler-icons"|"ux_icon"|"svg_inline"|"none"|Param, // Icon rendering: bootstrap-icons|tabler-icons|ux_icon|svg_inline|none. // Default: "bootstrap-icons"
 *     row_actions_display?: "icon"|"text"|"icon_text"|Param, // Table/list row actions: icon (glyph only) | text (label only) | icon_text (both). // Default: "icon"
 *     row_actions_confirm?: "inline"|"native"|"dialog"|Param, // confirm_message of 1.x row_actions POST hashes (2.22, REQ-UI-003): inline = onsubmit="return confirm(…)" (default, unchanged markup); native | dialog = no inline handler, the confirm-submit Stimulus peer asks (window.confirm or the kit <dialog>). native / dialog need the confirm-submit peer registered. // Default: "inline"
 *     table_confirm?: "per_row"|"shared"|Param, // Row actions with a Confirm in the `table` partial (2.68): per_row = one confirm <dialog> (title, message, POST form + CSRF) per row (default, deprecated: the default becomes shared in 3.0); shared = ONE dialog per table filled when it opens, each row keeps only its toggle and a hidden POST form. The `table` partial option confirm_shared wins. // Default: "per_row"
 *     action_icons?: array<string, scalar|Param|null>,
 *     action_variants?: array<string, scalar|Param|null>,
 *     panel_path_rewrites?: array<string, scalar|Param|null>,
 *     release_check?: array{ // Optional GitHub release-version checker (footer dialog + JSON endpoint). Off by default.
 *         enabled?: bool|Param, // Register the checker service + controller. Also import @NowoUiKitBundle/Resources/config/routes/release_check.yaml. Since 2.33 also a container parameter or "%env(bool:…)%" (false at runtime = the check is skipped and the endpoint answers 404). // Default: false
 *         github_repo?: scalar|Param|null, // Public GitHub repository "owner/name" whose releases are compared (e.g. nowo-tech/my-app). // Default: ""
 *         current_version?: scalar|Param|null, // Installed version label, clean semver x.y.z with optional "v" (e.g. "%app.version%"). Non-semver values skip the check. // Default: ""
 *         cache_ttl?: int|Param, // Seconds to cache the GitHub answer (cache.app). Default 12h. // Default: 43200
 *         default_branch?: scalar|Param|null, // Branch used as compare target when the installed version is already the latest. // Default: "main"
 *         user_agent?: scalar|Param|null, // User-Agent sent to api.github.com. // Default: "nowo-ui-kit-release-check"
 *         timeout?: float|Param, // Idle timeout in seconds of the GitHub "releases/latest" request (HttpClient "timeout"). Keep it below PHP max_execution_time (REQ-RUNTIME-001). // Default: 5.0
 *         releases_timeout?: float|Param, // Idle timeout in seconds of the GitHub "releases" listing used to count versions behind. Keep it below PHP max_execution_time (REQ-RUNTIME-001). // Default: 8.0
 *     },
 *     route_links?: array{ // Route (or route prefix) → link map read by nowo_ui_route_link(), e.g. for the page-edge "manual" tab (partials/_edge_tab.html.twig). A prefix matches the route itself or any route starting with "<prefix>_"; the longest prefix wins.
 *         base_url?: scalar|Param|null, // Prepended to every relative path (paths starting with "/", "//", "http://" or "https://" are used as is). // Default: ""
 *         default_testid?: scalar|Param|null, // testid returned for entries without their own. // Default: null
 *         routes?: array<string, Param|string|array{ // Default: []
 *             path?: scalar|Param|null,
 *             testid?: scalar|Param|null, // Default: null
 *         }>,
 *     },
 *     base_stylesheet?: bool|Param, // 2.51: link UiKit's opt-in default theme (css/nowo-ui-base.css) before nowo-ui.css in the document / error layouts: body font stack, page gutters and masthead height for hosts that bring no CSS framework and no theme stylesheet. Its rules nest in `@layer theme.nowo-ui-base`, below `base`, so a framework, host utilities and unlayered host CSS still win. Leave it false when the host already has a framework or a theme file. // Default: false
 *     font_preload?: array{ // 2.21: <link rel="preload" as="font" crossorigin> tags printed in the <head> of the document and error layouts (Twig nowo_ui_font_preload()) for the fonts painted above the fold. Empty = no tags.
 *         fonts?: list<scalar|Param|null>,
 *         manifest?: array{ // Hashed builds: pick the fonts from a Vite manifest (.vite/manifest.json). A missing manifest (dev server) prints nothing.
 *             path?: scalar|Param|null, // Absolute path of the manifest, e.g. "%kernel.project_dir%/public/build/.vite/manifest.json"; null = off. // Default: null
 *             entry?: scalar|Param|null, // Manifest entry whose "assets" list holds the fonts. // Default: "assets/app.js"
 *             prefixes?: list<scalar|Param|null>,
 *             base?: scalar|Param|null, // Public URL prefix of the manifest assets. // Default: "/build/"
 *         },
 *     },
 *     appearance?: array{ // Optional site appearance SPI (presets, --nowo-ui-* token emitter, Twig functions). Off by default.
 *         enabled?: bool|Param, // Default: false
 *         provider?: scalar|Param|null, // Service id implementing AppearanceProviderInterface (host storage). Null = the config defaults below (or, 2.40, the brand provider: see brand). // Default: null
 *         brand?: "auto"|"off"|Param, // 2.40 (spec 220): auto = with provider null and a nowo-tech/brand-contracts BrandProviderInterface service, the brand drives the name, eyebrow, colours and logos (corner, border and footer stay from defaults). off = always the defaults. No brand service = no change. // Default: "auto"
 *         head_links?: bool|Param, // 2.40: the kit layouts (document, error) print nowo_ui_appearance_head() in <head>: favicon / apple-touch links of the appearance logos and meta theme-color (paper colour per colour scheme). Off = the 2.39 <head>. // Default: false
 *         defaults?: array{
 *             brand_name?: scalar|Param|null, // Default: ""
 *             brand_eyebrow?: scalar|Param|null, // Default: ""
 *             preset?: scalar|Param|null, // Preset whose light colours are the default. // Default: "slate"
 *             preset_dark?: scalar|Param|null, // Preset whose dark colours are the default. // Default: "midnight"
 *             corner_style?: "sharp"|"soft"|"rounded"|Param, // Default: "soft"
 *             border_strength?: "subtle"|"medium"|"strong"|Param, // Default: "medium"
 *             footer_fixed?: bool|Param, // Default: false
 *         },
 *         presets?: array<string, array{ // Default: []
 *             mode?: "light"|"dark"|Param, // Default: "light"
 *             light?: array{
 *                 accent?: scalar|Param|null,
 *                 accent_deep?: scalar|Param|null,
 *                 danger?: scalar|Param|null,
 *                 warn?: scalar|Param|null,
 *                 paper?: scalar|Param|null,
 *                 ink?: scalar|Param|null,
 *                 surface?: scalar|Param|null,
 *             },
 *             dark?: array{
 *                 accent?: scalar|Param|null,
 *                 accent_deep?: scalar|Param|null,
 *                 danger?: scalar|Param|null,
 *                 warn?: scalar|Param|null,
 *                 paper?: scalar|Param|null,
 *                 ink?: scalar|Param|null,
 *                 surface?: scalar|Param|null,
 *             },
 *         }>,
 *         builtin_presets?: list<scalar|Param|null>,
 *         kit_tokens?: bool|Param, // Emit the --nowo-ui-* tokens. False = only the token_aliases are written. // Default: true
 *         token_aliases?: array<string, list<scalar|Param|null>>,
 *         selectors?: array{ // Selectors of the three emitted blocks.
 *             root?: scalar|Param|null, // Default: ":root"
 *             light?: scalar|Param|null, // Default: ":root, [data-theme=\"light\"]"
 *             dark?: scalar|Param|null, // Default: "[data-theme=\"dark\"]"
 *         },
 *         shadow_rgb_fallback?: scalar|Param|null, // --nowo-ui-shadow-rgb when the light ink colour is not hex ("r g b"). // Default: "15 23 42"
 *     },
 *     layouts?: array{ // Layouts the page scaffolds extend (Twig global nowo_ui_layout). Host layouts or one-file bridges must render the canonical nowo_ui_* blocks.
 *         admin?: scalar|Param|null, // Default: "@NowoUiKit/layout/admin.html.twig"
 *         guest?: scalar|Param|null, // Default: "@NowoUiKit/layout/guest.html.twig"
 *     },
 *     breadcrumbs?: array{ // Page header breadcrumbs: BreadcrumbKit (breadcrumb_render) when installed and enabled here, else the plain trail from PageHeader::breadcrumbs.
 *         breadcrumb_kit?: bool|Param, // Use BreadcrumbKit when its breadcrumb_render() Twig function exists. // Default: true
 *         collection?: scalar|Param|null, // BreadcrumbKit collection code (null = its default collection). PageHeader::breadcrumbCollection overrides it. // Default: null
 *         enabled?: bool|Param, // 2.3.1: false drops the breadcrumb trail (BreadcrumbKit and PageHeader::breadcrumbs) from every page header, e.g. when the host layout renders its own. // Default: true
 *     },
 *     header?: array{ // 2.27 compact header: the default page-header presentation (a request attribute _nowo_ui_header_presentation overrides it per request) and where PageHeader::actions go in the compact presentation.
 *         presentation?: "standard"|"compact"|"inline"|"no_intro"|"no_title"|"no_header"|Param, // standard (default) | compact | inline | no_intro | no_title | no_header: in compact the page header keeps a visually hidden h1 and leaves its intro, breadcrumbs and back link to the top bar (header_context); 2.39: inline puts the intro on the title row, no_intro drops the intro, no_title keeps the h1 visually hidden, no_header does both. // Default: "standard"
 *         compact_actions?: "page"|"bar"|Param, // page (default): header.actions stay in the page header; bar: in the compact presentation the page header leaves them out (the host shows them in the top bar through the page_actions partial). extra_actions always stay. // Default: "page"
 *     },
 *     auth_panel?: array{ // 2.44: the auth scaffold (page/auth.html.twig) panel (Twig global nowo_ui_kit_auth_panel).
 *         brand?: "auto"|"none"|Param, // auto (default, the 2.43 markup): the panel brand region prints the appearance logo lockup, else AuthPage::brand as text; none: the panel prints no brand region (a host guest layout that prints its own brand). A render variable nowo_ui_auth_brand (auto | none) wins over it. // Default: "auto"
 *     },
 *     dialogs?: array{ // 2.70: the runtime that drives the on-demand dialogs (the remote_form_dialog shell, confirm_dialog with dialog_src, the shared confirm dialog of confirm_shared / table_confirm: shared).
 *         runtime?: "iife"|"stimulus"|Param, // iife (default, unchanged markup): js/nowo-ui-dialog.js and js/nowo-ui-confirm.js drive them. stimulus: the shells also carry the Stimulus peers (remote-form-dialog in delegated mode, confirm-shared), for pages that load only the peers; the openers keep their markup, and with both runtimes loaded the peers win (the IIFE runtimes leave a dialog claimed by a peer alone). The partial option `runtime` (or `stimulus: true` on confirm_dialog) wins. // Default: "iife"
 *     },
 *     remote_dialog?: array{ // 2.28 remote form dialog (X-Nowo-Dialog requests).
 *         convert_redirects?: bool|Param, // Turn a RedirectResponse answered to a dialog request (X-Nowo-Dialog: 1, main request) into 204 + X-Nowo-Redirect when its Location is a same-origin path, so redirectToRoute() controllers work in the dialog without code changes. // Default: false
 *         step_routes?: list<scalar|Param|null>,
 *         direct_get?: array{ // 2.73: remote dialog content opened directly (address bar, bookmark, a link from another site). A top-level GET of a route listed here (Sec-Fetch-Mode: navigate, no dialog header, not from a page of this origin unless redirect_same_origin) answered 200 is redirected (302) to its owning page with a reopen query (`<query_parameter>[route]` + `[params]`), and the owning page opens the dialog on that route. Opt-in per route, empty by default; a kit prepends its own routes. Denied requests (403/404) are never redirected.
 *             query_parameter?: scalar|Param|null, // Name of the reopen query parameter on the owning page. // Default: "_dialog"
 *             routes?: array<string, bool|array{ // Default: []
 *                 enabled?: bool|Param, // false (or the entry itself set to false) unmarks a route a kit marked. // Default: true
 *                 page?: scalar|Param|null, // Default: null
 *                 dialog?: scalar|Param|null, // Default: null
 *                 page_parameters?: list<scalar|Param|null>,
 *                 page_defaults?: array<string, scalar|Param|null>,
 *                 page_resolver?: scalar|Param|null, // 2.74: id of a Nowo\UiKitBundle\Dialog\RemoteDialogPageResolverInterface service for page parameters that come from the record (it runs after the controller's access check; null or an exception = no redirect). // Default: null
 *                 redirect_same_origin?: bool|Param, // Also redirect a navigation started from a page of this origin (Sec-Fetch-Site: same-origin: a link followed without JavaScript or opened in a new tab). Default false: those keep the route's own page (the no-JS fallback). // Default: false
 *             }>,
 *         },
 *         request_header?: scalar|Param|null, // 2.33: request header the dialog sends with "1" (both drivers, RemoteDialogResponder, the redirect listener, nowo_ui_dialog_request()). // Default: "X-Nowo-Dialog"
 *         redirect_header?: scalar|Param|null, // 2.33: response header of the success answer (204 + <path>: the dialog closes and the page goes there). // Default: "X-Nowo-Redirect"
 *         location_header?: scalar|Param|null, // 2.33: response header of the step answer (204 + <path>: the dialog stays open and loads the next step). // Default: "X-Nowo-Dialog-Location"
 *     },
 *     theme?: array{ // Global theme (REQ-UI-003): semantic slot classes / attributes, partial overrides and --nowo-ui-* tokens, configured once for every bundle.
 *         framework_defaults?: bool|Param, // false = slots print the semantic nowo-ui-* class and the host classes only (no UiKit framework defaults such as btn / badge / card). Per slot: classes.<slot>: {value: …, framework_defaults: false}. // Default: true
 *         classes?: array<string, mixed>,
 *         attributes?: array<string, array<string, mixed>>,
 *         partials?: array<string, scalar|Param|null>,
 *         tokens?: array<string, mixed>,
 *         tokens_dark?: array<string, mixed>,
 *         confirm_message_in_header?: bool|Param, // Confirm dialogs and the full-page confirm render the message inside the header, under the title (hosts whose dialog header is title + message). View\Confirm::messageInHeader wins when set. // Default: false
 *         form_actions_order?: "cancel_first"|"primary_first"|Param, // 2.66: order of the form actions row (form scaffold, `form_actions` partial). primary_first (default; 2.66.1 restores the 2.65 order) = the primary first, secondary actions, Cancel last; cancel_first (opt-in) = Cancel, secondary actions, then the primary last, on the right. Dialog footers, dialog form fragments (Cancel closes the dialog), the full-page confirm and the wizard always keep Cancel / Back first. The DOM order is the visual and focus order (never reversed with CSS). // Default: "primary_first"
 *         popover_menus?: bool|Param, // 2.4: menu / kebab / row-action menus render their panel as a native [popover] (browser top layer: never clipped by table scrollers or cards; nowo-ui-popover.js places it). The partial option `popover` wins. // Default: false
 *         context_menus?: bool|Param, // 2.54: kebab / row-action menus also open as the context menu of the row or card around them (right-click, the ContextMenu key, Shift+F10, long press on touch), with the same items. Loads the opt-in context-menu runtime through the scripts partial. The partial option `context_menu` wins; data-nowo-ui-context-menu="off" opts a row out. // Default: false
 *         form_errors_after_widget?: bool|Param, // 2.10: the UiKit form theme (form/nowo_ui_layout.html.twig) prints a field's errors after its widget (and before the help), instead of Symfony's order (label, errors, widget, help). // Default: false
 *         menu_semantics?: null|"menu"|"disclosure"|Param, // 2.28: ARIA of popover menus with items. null (default) = as 2.27; menu = APG menu button (role="menu" / menuitem, arrow keys in nowo-ui-popover.js); disclosure = no aria-haspopup. The menu partial option `menu_semantics` wins. // Default: null
 *         dialog?: array{ // 2.31: kit dialog options (docs/THEMING.md#dialog-sizes-229).
 *             height?: "content"|"size"|Param, // 2.31: content (default, dialog rule v2) = a dialog is as tall as its content, capped at min(the size's height token, 100dvh - 2rem), only the body scrolls; size = every dialog with a field, list, table or fold has the size's height (2.29 / 2.30), printed as --nowo-ui-dialog-fill: 1 by nowo_ui_theme_css(). // Default: "content"
 *         },
 *         focus_mode?: array{ // 2.55: shell focus mode — [data-nowo-ui-focus-mode] toggles hide the shell regions (level 1) and optionally enter the browser fullscreen (level 2); js/nowo-ui-focus-mode.js. See docs/USAGE.md#shell-focus-mode-255.
 *             enabled?: bool|Param, // false (default): no shell attributes, no focus bar, the focus_mode_toggle partial renders nothing and the scripts partial does not load the runtime. // Default: false
 *             regions?: list<scalar|Param|null>,
 *             keep?: list<scalar|Param|null>,
 *             shortcut?: scalar|Param|null, // Key that toggles level 1 on pages with a toggle (never while typing, with a modifier pressed or with a dialog / menu open); e.g. F or Alt+Shift+F. null or false: no shortcut. // Default: "F"
 *             fullscreen?: bool|Param, // Offer level 2 (the browser fullscreen on the shell, from the focus bar or a fullscreen toggle). Unsupported or refused by the browser: level 1 stays. // Default: true
 *         },
 *         bundles?: array<string, array{ // Default: []
 *             framework_defaults?: bool|Param, // Override of theme.framework_defaults for this bundle (unset = inherit).
 *             classes?: array<string, mixed>,
 *             attributes?: array<string, array<string, mixed>>,
 *             partials?: array<string, scalar|Param|null>,
 *             tokens?: array<string, mixed>,
 *             tokens_dark?: array<string, mixed>,
 *             pages?: array<string, array{ // Default: []
 *                 framework_defaults?: bool|Param, // Override of theme.framework_defaults for this page type (unset = inherit).
 *                 classes?: array<string, mixed>,
 *                 attributes?: array<string, array<string, mixed>>,
 *             }>,
 *         }>,
 *         pages?: array<string, array{ // Default: []
 *             framework_defaults?: bool|Param, // Override of theme.framework_defaults for this page type (unset = inherit).
 *             classes?: array<string, mixed>,
 *             attributes?: array<string, array<string, mixed>>,
 *             header_actions_in_filters?: bool|Param, // list only: render the page-header actions at the end of the filter row instead of the page header (ListPage::headerActionsInFilters wins when set; unset = false).
 *             filters?: array{ // list only (2.30): host options of the list scaffold filters (page/_list_filters.html.twig). Unset = the 2.29 output.
 *                 display?: null|"text"|"icon"|"icon_text"|Param, // Default display of the apply / clear / extra filter buttons (ListPage::filtersDisplay and Action::display win; set, the plain clear link follows it too). null = the 2.29 behaviour. // Default: null
 *                 submit_icon?: scalar|Param|null, // Icon of the apply button when it shows one (components/_icon.html.twig name; null = filter). ListPage::filtersSubmit->icon wins. // Default: null
 *                 clear_icon?: scalar|Param|null, // Icon of the plain clear link (ListPage::filtersClearHref) when it shows one (null = filter_off). // Default: null
 *                 submit_class?: scalar|Param|null, // Host classes of the apply button, replacing its btn_<variant> slot classes (nowo-ui-filters__submit and, icon-only, the btn_icon slot stay). null = the slot classes. // Default: null
 *                 clear_class?: scalar|Param|null, // Host classes of the clear button (plain link or ListPage::filtersClear Action), replacing its btn_<variant> slot classes. null = the slot classes. // Default: null
 *                 grid?: scalar|Param|null, // Grid tracks of the filter fields: auto-fit (default: a lone filter stretches across the card), auto-fill (empty tracks keep their width) or a grid-template-columns track list such as "repeat(auto-fill, minmax(min(100%, 13rem), 1fr))" (printed as the --nowo-ui-filters-grid-columns token by nowo_ui_tokens(); no inline style). // Default: "auto-fit"
 *                 fold?: array{ // Fold toggle of the filters card (partials/_filters_collapse.html.twig, Stimulus peer filters-collapse). ListPage::filtersFold wins.
 *                     enabled?: bool|Param, // Render the fold toggle (the card renders open unless the cookie remembers it folded). // Default: false
 *                     cookie?: scalar|Param|null, // Cookie remembering the folded pages (comma-separated page keys; SameSite=Lax, no secrets). // Default: "nowo_ui_filters_collapsed"
 *                     cookie_path?: scalar|Param|null, // Path of that cookie. // Default: "/"
 *                     icons?: array{
 *                         expanded?: scalar|Param|null, // Icon while the card is open. // Default: "chevron_up"
 *                         collapsed?: scalar|Param|null, // Icon while the card is folded. // Default: "chevron_down"
 *                     },
 *                     testids?: bool|Param, // data-testid filters-collapse-toggle / filters-collapse-summary. // Default: false
 *                     morph?: bool|Param, // Add the <morph-icon> of assets/morphicons to the toggle. // Default: false
 *                 },
 *                 sheet?: bool|Param, // 2.65: below 48rem the filters card folds behind a "Filters (n)" button that opens it in a native modal <dialog> bottom sheet (the filter_bar sheet: macros/filter_sheet.html.twig, runtime filter-sheet, appended to the scripts partial by itself). false = the 2.64 output. // Default: false
 *             },
 *         }>,
 *     },
 *     error_pages?: array{ // Kit error pages (2.6): templates/bundles/TwigBundle/Exception/error.html.twig = {% extends '@NowoUiKit/error/status.html.twig' %}.
 *         layout_template?: scalar|Param|null, // Document the status template extends: the kit layout, or a host template extending it (own <head> assets, brand, chat dock…). // Default: "@NowoUiKit/error/layout.html.twig"
 *         translation_domain?: scalar|Param|null, // Domain of the page texts (e.g. messages). Keys missing there fall back to UiKit's own NowoUiKitBundle error.* texts. // Default: "NowoUiKitBundle"
 *         translation_prefix?: scalar|Param|null, // Key prefix: <prefix>.<code>.title|lead|hint|image_alt, <prefix>.generic.*, <prefix>.home|retry|back|retry_after|auto_retry|skip_to_content. // Default: "error"
 *         home_path?: scalar|Param|null, // Href of the "Back to home" button. // Default: "/"
 *         illustrations?: array<string, Param|string|array{ // Default: []
 *             path?: scalar|Param|null,
 *             width?: int|Param, // Default: null
 *             height?: int|Param, // Default: null
 *             webp?: bool|Param|null, // Default: null
 *             extension?: scalar|Param|null, // Default: null
 *         }>,
 *         illustration_width?: int|Param, // Default intrinsic width of the illustrations. // Default: 1024
 *         illustration_height?: int|Param, // Default intrinsic height of the illustrations. // Default: 683
 *         illustration_provider?: scalar|Param|null, // 2.47: service id implementing Nowo\UiKitBundle\View\ErrorIllustrationProviderInterface, asked first per status code (null answer, any exception or an invalid illustration → the illustrations map). Must be fast and must not need the database. Null = the map only. // Default: null
 *         illustration_provider_budget_ms?: int|Param, // 2.47: when > 0, a provider call slower than this many milliseconds makes the rest of the same request skip the provider (logged once). 0 = no budget. // Default: 0
 *         webp?: bool|Param, // Illustrations ship a .webp next to the fallback image (<source type="image/webp">). // Default: true
 *         retry_statuses?: list<int|Param>,
 *         back_link_statuses?: list<int|Param>,
 *         auto_retry_seconds?: int|Param, // A 5xx on GET reloads itself after this many seconds (REQ-ERROR-001 item 10; 0 = never). Never on POST. // Default: 600
 *         theme_storage?: scalar|Param|null, // localStorage key of the theme (data-nowo-ui-theme-storage on <html> and the toggle), e.g. the host's beacon-theme. // Default: "nowo-ui-theme"
 *         theme_toggle?: bool|Param, // Render the light / dark toggle in the top controls. // Default: true
 *         html_attributes?: array<string, mixed>,
 *     },
 *     shell?: array{ // Signed-in app shell (2.6, @NowoUiKit/shell/_open|_close|_shell|_burger.html.twig; Twig global nowo_ui_kit_shell).
 *         kit_styles?: bool|Param, // Add the kit shell classes (nowo-ui-shell, nowo-ui-header, nowo-ui-aside…) painted by nowo-ui.css and driven by nowo-ui-shell.js. false: only the app_* slot classes (host shell CSS / JS). // Default: true
 *         sidebar_cookie?: scalar|Param|null, // Cookie holding the desktop aside mode (e.g. beacon_sidebar), read server-side so the first paint is already collapsed / rail; null = expanded unless the template passes collapsed. // Default: null
 *         sidebar_hidden_value?: scalar|Param|null, // Cookie value of the hidden aside. // Default: "collapsed"
 *         sidebar_rail_value?: scalar|Param|null, // Cookie value of the icons-only rail. // Default: "rail"
 *         sidebar_storage?: scalar|Param|null, // localStorage key of the aside mode (data-nowo-ui-sidebar-storage on the shell root; kit_styles + rail only). // Default: null
 *         sidebar_layout?: "below-header"|"full-height"|Param, // 2.32: below-header (default, the 2.31 markup byte for byte) | full-height: on desktop the aside runs from the top edge with the burger and the brand in its head (aside_brand_html / brand_icon_html + brand_name / brand_html), the header and the footer start at its right edge. The app_shell_open option sidebar_layout, then the request attribute _nowo_ui_sidebar_layout, win over it. // Default: "below-header"
 *         sidebar_style?: "classic"|"inset"|Param, // 2.52: classic (default, the 2.51 markup byte for byte) | inset: on desktop the header, the aside and the footer share one shell surface with no border between them, and the content is an inset panel with rounded corners (tokens --nowo-ui-shell-inset-gap / -radius / -surface / -panel-surface). Phones are unchanged. The app_shell_open option sidebar_style, then the request attribute _nowo_ui_sidebar_style, win over it. // Default: "classic"
 *         brand?: array{ // 2.32: the shell brand from config (no template override): the aside head of the full-height layout, and the header brand when a page passes neither brand_html nor brand. The app_shell_open options brand_name / brand_href / brand_icon_src / brand_icon_html / aside_brand_html win.
 *             name?: scalar|Param|null, // Brand name (text); the icons-only rail hides it and keeps it as the link name. // Default: null
 *             href?: scalar|Param|null, // Brand link: relative, http, https or mailto (validated when the container compiles; javascript:, data: and other schemes are refused). // Default: null
 *             icon_src?: scalar|Param|null, // Brand icon image URL (e.g. /images/logo.svg; prefer same-origin or https), rendered as <img> in every aside mode; without it the name's initial. Relative, http or https only (validated when the container compiles). // Default: null
 *         },
 *         hover_expand?: bool|Param, // 2.32: with kit_styles and rail_mode, the icons-only rail widens over the page while the pointer or the keyboard focus is on it (data-nowo-ui-sidebar-hover-expand on the shell root, is-aside-peek set by nowo-ui-shell.js). The app_shell_open option hover_expand wins. // Default: false
 *     },
 * }
 * @psalm-type NowoSelectAllChoiceConfig = array{
 *     default_label?: scalar|Param|null, // Default translation key for the "Select all" label when not overridden per field. // Default: "form.select_all"
 *     default_group_label?: scalar|Param|null, // Default translation key for the per-group "Select all in %group%" label (select_all_groups). Receives the %group% parameter. // Default: "form.select_all_in_group"
 *     default_position?: scalar|Param|null, // Default position of the toggle: "before" or "after" the choices. // Default: "before"
 *     default_toggle_css_class?: scalar|Param|null, // Default CSS class for the "Select all" checkbox/input. // Default: "form-check-input"
 *     default_wrapper_css_class?: scalar|Param|null, // Default CSS class for the wrapper div that contains the toggle checkbox and its label (e.g. form-check for Bootstrap). // Default: "form-check"
 *     default_label_css_class?: scalar|Param|null, // Default CSS class for the "Select all" label (e.g. form-check-label for Bootstrap). // Default: "form-check-label"
 *     default_container_css_class?: scalar|Param|null, // Default CSS class for the outer wrapper div (toggle + choices). // Default: "form-check mb-2"
 *     translation_domain?: scalar|Param|null, // Default translation domain for the "Select all" label (bundle uses NowoSelectAllChoiceBundle). // Default: "NowoSelectAllChoiceBundle"
 *     form_theme?: "form_div_layout.html.twig"|"form_table_layout.html.twig"|"bootstrap_5_layout.html.twig"|"bootstrap_5_horizontal_layout.html.twig"|"bootstrap_4_layout.html.twig"|"bootstrap_4_horizontal_layout.html.twig"|"bootstrap_3_layout.html.twig"|"bootstrap_3_horizontal_layout.html.twig"|"foundation_5_layout.html.twig"|"foundation_6_layout.html.twig"|"tailwind_2_layout.html.twig"|Param, // Base form layout template used for choice widgets. Must be one of Symfony's form themes (e.g. form_div_layout.html.twig, bootstrap_5_layout.html.twig). See docs/CONFIGURATION.md. // Default: "form_div_layout.html.twig"
 *     debug?: bool|Param, // When true, the frontend logs all debug/info/warn messages to the console. When false, only the initial "script loaded" message is shown. // Default: false
 * }
 * @psalm-type FosCkEditorConfig = array{
 *     enable?: bool|Param, // Default: true
 *     async?: bool|Param, // Default: false
 *     auto_inline?: bool|Param, // Default: true
 *     inline?: bool|Param, // Default: false
 *     autoload?: bool|Param, // Default: true
 *     jquery?: bool|Param, // Default: false
 *     require_js?: bool|Param, // Default: false
 *     input_sync?: bool|Param, // Default: false
 *     base_path?: scalar|Param|null, // Default: "bundles/fosckeditor/"
 *     js_path?: scalar|Param|null, // Default: "bundles/fosckeditor/ckeditor.js"
 *     jquery_path?: scalar|Param|null, // Default: "bundles/fosckeditor/adapters/jquery.js"
 *     default_config?: scalar|Param|null, // Default: null
 *     configs?: array<string, array<string, mixed>>,
 *     plugins?: array<string, array{ // Default: []
 *         path?: scalar|Param|null,
 *         filename?: scalar|Param|null,
 *     }>,
 *     styles?: array<string, list<array{ // Default: []
 *         name?: scalar|Param|null,
 *         type?: scalar|Param|null,
 *         widget?: scalar|Param|null,
 *         element?: mixed,
 *         styles?: array<string, scalar|Param|null>,
 *         attributes?: array<string, scalar|Param|null>,
 *     }>>,
 *     templates?: array<string, array{ // Default: []
 *         imagesPath?: scalar|Param|null,
 *         templates?: list<array{ // Default: []
 *             title?: scalar|Param|null,
 *             image?: scalar|Param|null,
 *             description?: scalar|Param|null,
 *             html?: scalar|Param|null,
 *             template?: scalar|Param|null,
 *             template_parameters?: array<string, scalar|Param|null>,
 *         }>,
 *     }>,
 *     filebrowsers?: array<string, scalar|Param|null>,
 *     toolbars?: array{
 *         configs?: array<string, list<mixed>>,
 *         items?: array<string, list<mixed>>,
 *     },
 * }
 * @psalm-type NowoOtpInputConfig = array{
 *     length?: int|Param, // Default: 6
 *     numeric_only?: bool|Param, // Default: true
 *     uppercase?: bool|Param, // Default: true
 *     form_theme?: "form_div_layout.html.twig"|"form_table_layout.html.twig"|"bootstrap_5_layout.html.twig"|"bootstrap_5_horizontal_layout.html.twig"|"bootstrap_4_layout.html.twig"|"bootstrap_4_horizontal_layout.html.twig"|"bootstrap_3_layout.html.twig"|"bootstrap_3_horizontal_layout.html.twig"|"foundation_5_layout.html.twig"|"foundation_6_layout.html.twig"|"tailwind_2_layout.html.twig"|Param, // Default: "form_div_layout.html.twig"
 * }
 * @psalm-type NowoPhoneInputConfig = array{
 *     country_prefix_selector?: bool|Param, // Enable country prefix selector by default // Default: true
 *     default_country?: scalar|Param|null, // Default ISO 3166-1 alpha-2 country code // Default: "ES"
 *     preferred_countries?: list<scalar|Param|null>,
 *     allowed_countries?: list<scalar|Param|null>,
 *     excluded_countries?: list<scalar|Param|null>,
 *     value_format?: "CONCATENATED"|"SEPARATED"|"OBJECT"|Param, // Default model value format // Default: "CONCATENATED"
 *     prefix_display?: "FULL"|"PREFIX_ONLY"|"FLAG_ONLY"|"FLAG_AND_PREFIX"|"ISO_AND_PREFIX"|Param, // How country prefixes are displayed in the selector // Default: "FLAG_AND_PREFIX"
 *     show_flag?: bool|Param, // Show country flags in the prefix selector (set false for prefix-only UI) // Default: true
 *     prefix_search?: bool|Param, // Show a search box in the visual prefix dropdown // Default: true
 *     flag_display?: "EMOJI"|"CSS_ICON"|"UX_ICON"|"NONE"|Param, // How country flags are rendered in the prefix selector // Default: "CSS_ICON"
 *     container_classes?: list<scalar|Param|null>,
 *     prefix_selector_classes?: list<scalar|Param|null>,
 *     national_number_classes?: list<scalar|Param|null>,
 *     use_phone_form_theme?: bool|Param, // Use the bundle form theme for rendering // Default: true
 *     trim?: bool|Param, // Trim whitespace from national number input // Default: true
 *     invalid_message?: scalar|Param|null, // Default: "The phone number is invalid."
 *     phone_validation?: "COUNTRY"|"PREFIX"|"NONE"|Param, // Validate national numbers using country ISO (COUNTRY), dial prefix (PREFIX) or disable (NONE) // Default: "COUNTRY"
 *     use_libphonenumber?: bool|Param, // Use giggsey/libphonenumber-for-php when installed for validation // Default: true
 *     national_number_checker?: scalar|Param|null, // Service id of your own Nowo\PhoneInputBundle\Phone\NationalPhoneNumberChecker. When set it is used for validation instead of libphonenumber and the bundled patterns, whatever use_libphonenumber says (since 1.7.0) // Default: null
 * }
 * @psalm-type NowoPasswordToggleConfig = array{
 *     toggle?: bool|Param, // Enable/disable toggle functionality by default // Default: true
 *     visible_icon?: scalar|Param|null, // Icon when password is hidden (default) // Default: "tabler:eye-off"
 *     hidden_icon?: scalar|Param|null, // Icon when password is visible (default) // Default: "tabler:eye"
 *     visible_label?: scalar|Param|null, // Label when password is hidden (default) // Default: "Show"
 *     hidden_label?: scalar|Param|null, // Label when password is visible (default) // Default: "Hide"
 *     button_classes?: list<scalar|Param|null>,
 *     toggle_container_classes?: list<scalar|Param|null>,
 *     use_toggle_form_theme?: bool|Param, // Use the bundle's form theme for rendering (default) // Default: true
 *     always_empty?: bool|Param, // Always render empty value (default) // Default: true
 *     trim?: bool|Param, // Trim whitespace (default) // Default: false
 *     javascript?: "web_component"|"stimulus"|"none"|Param, // How the toggle behaviour is attached (all CSP-safe, no inline handlers): "web_component" = widget emits one <script src> for nowo-password-toggle.js (with the CSP nonce); "stimulus" = no script tag, renders data-controller/data-action for the shipped Stimulus controller; "none" = no script tag, the host loads nowo-password-toggle.js itself. // Default: "web_component"
 *     stimulus_controller?: scalar|Param|null, // Stimulus controller identifier used when javascript is "stimulus". // Default: "nowo-password-toggle"
 *     csp_nonce_attribute?: scalar|Param|null, // Request attribute holding the CSP nonce; added as nonce="..." to the <script> the widget emits. Empty string disables. // Default: "csp_nonce"
 *     extend_core_password_type?: bool|Param, // 2.7: also give Symfony's own PasswordType (and RepeatedType of it) the toggle, through a form type extension. Off by default (BC); a field opts out with toggle: false. // Default: false
 *     translation_domain?: scalar|Param|null, // 2.7: translation domain of visible_label / hidden_label (null = printed as is). The bundle ships "NowoPasswordToggleBundle" (keys show / hide and Show / Hide, 7 locales). // Default: null
 *     invalid_message?: scalar|Param|null, // Invalid message (default) // Default: "The password is invalid."
 * }
 * @psalm-type NowoPasswordStrengthConfig = array{
 *     form_theme?: scalar|Param|null, // Base Symfony form layout (must match twig.form_themes in the app). // Default: "form_div_layout.html.twig"
 *     feedback_position?: "above"|"below"|Param, // Default: "below"
 *     show_requirements?: bool|Param, // Default: true
 *     live_feedback?: bool|Param, // Default: true
 *     default_profile?: scalar|Param|null, // Profile used when a field or constraint gives no explicit level (REQ-CFG-001). Must exist under profiles. // Default: "medium"
 *     generator_mode?: "off"|"input"|"modal"|Param, // Default password generator: off, fill input (visible), or modal with copy. // Default: "off"
 *     generator_count?: int|Param, // Number of suggestions in modal mode. // Default: 3
 *     use_password_toggle?: bool|Param, // When true, use PasswordToggleBundle as parent if installed; ignored when parent_form_type is set explicitly. // Default: true
 *     ui_translation_domain?: scalar|Param|null, // Translation domain of the widget copy (requirements, generator). null = the field translation_domain (default NowoPasswordStrengthBundle); set NowoPasswordStrengthBundle when your forms use another domain for labels (2.8). // Default: null
 *     csp_nonce_attribute?: scalar|Param|null, // Request attribute holding the per-request CSP nonce (nowo-tech convention: csp_nonce, set by HttpHardeningBundle). The form type stamps it on the widget (data-nonce, data-password-strength-nonce) so password-strength.js nonces the <style> it injects. Empty string disables. // Default: "csp_nonce"
 *     ui_classes?: array{ // 2.11: class strings that replace the ui_framework preset ones (null keeps the preset). Each replaces the whole string, so keep the password-strength-* classes you style.
 *         generate_button?: scalar|Param|null, // The "Generate" button (Twig theme). // Default: null
 *         button_primary?: scalar|Param|null, // "Use" in the generator modal. // Default: null
 *         button_secondary?: scalar|Param|null, // "Copy" and "Close" in the generator modal. // Default: null
 *         requirement_met?: scalar|Param|null, // Default: null
 *         requirement_unmet?: scalar|Param|null, // Default: null
 *         requirements_list?: scalar|Param|null, // Default: null
 *         feedback?: scalar|Param|null, // The live feedback wrapper. // Default: null
 *         alert?: scalar|Param|null, // Added to the feedback wrapper above the field while a requirement is unmet. // Default: null
 *     },
 *     parent_form_type?: scalar|Param|null, // Parent form type FQCN. null = auto: Symfony PasswordType, or PasswordToggleBundle PasswordType when installed and use_password_toggle is true. // Default: null
 *     profiles?: array<string, array{ // Default: {"weak":{"min_length":6},"medium":{"min_length":8,"require_lowercase":true,"require_uppercase":true,"require_digit":true},"strong":{"min_length":12,"require_lowercase":true,"require_uppercase":true,"require_digit":true,"require_special":true}}
 *         min_length?: int|Param,
 *         max_length?: int|Param,
 *         require_lowercase?: bool|Param,
 *         require_uppercase?: bool|Param,
 *         require_digit?: bool|Param,
 *         require_special?: bool|Param,
 *         special_chars?: scalar|Param|null,
 *         disallow_whitespace?: bool|Param,
 *         not_contain?: list<scalar|Param|null>,
 *         min_unique_chars?: int|Param,
 *         regex?: scalar|Param|null,
 *         regex_message?: scalar|Param|null,
 *         lowercase?: bool|Param,
 *         uppercase?: bool|Param,
 *         digit?: bool|Param,
 *         special?: bool|Param,
 *         no_whitespace?: bool|Param,
 *     }>,
 * }
 * @psalm-type NowoIconSelectorConfig = array{
 *     icon_sets?: list<scalar|Param|null>,
 *     use_iconify_collection?: bool|Param, // When true, the server fetches the full icon list from api.iconify.design/collection for each icon_sets entry (requires symfony/http-client). When false, the bundle static list is used. Also sets the default of "source" (true = iconify, false = bundle). // Default: false
 *     source?: "iconify"|"bundle"|"ux_icons_local"|Param, // Where the picker reads the icon list and the SVG previews from. "iconify": the browser calls api.iconify.design (third-party requests). "bundle": same-origin only, from the bundle icons and SVG endpoints. "ux_icons_local": same-origin only, offering just the SVG files committed under the UX Icons directory (ux_icons_dir) whose prefix belongs to icon_sets. Null = "iconify" when use_iconify_collection is true, else "bundle". // Default: null
 *     ux_icons_dir?: scalar|Param|null, // Directory scanned by source "ux_icons_local". Null = the ux_icons.icon_dir setting when the host sets it, else %kernel.project_dir%/assets/icons (the UX Icons default). // Default: null
 *     stylesheet_nonce?: bool|Param, // When true, the stylesheet <link> carries the CSP nonce: the "csp_nonce" request attribute (nowo-tech HttpHardening convention) when present, else NelmioSecurityBundle getNonce("style"). Off by default: asking Nelmio creates a style nonce, and browsers then ignore 'unsafe-inline' for every other inline style on the page. // Default: false
 *     include_stylesheet?: bool|Param, // When true, the form theme links the bundle stylesheet (asset package nowo_icon_selector, icon-selector.css) next to each widget. Set false when your layout or asset pipeline loads icon-selector.css itself. The bundle never injects inline <style> elements or style attributes (strict CSP). // Default: true
 *     iconify_http_timeout?: float|Param, // HTTP timeout in seconds for each Iconify collection API request when use_iconify_collection is true. Keep below PHP max_execution_time / FrankenPHP write timeout. // Default: 15.0
 *     icons_api_path?: scalar|Param|null, // Path for the JSON API that returns available icons. Used by the frontend to fetch the list. // Default: "/api/icon-selector/icons"
 *     form_theme?: scalar|Param|null, // Base form layout so the icon selector theme matches your app (e.g. form_div_layout.html.twig, bootstrap_5_layout.html.twig). Must match twig.form_themes. // Default: "form_div_layout.html.twig"
 *     theme?: "auto"|"uikit"|"bootstrap"|Param, // 1.8: look of the picker widget. "uikit": neutral markup styled from the UiKit design tokens (--nowo-ui-*, CSS system colours as fallbacks; follows prefers-color-scheme and UiKit data-theme), no Bootstrap classes. "bootstrap": the Bootstrap utility classes of 1.7 (unchanged). "auto" (default): "uikit" when NowoUiKitBundle is registered, else "bootstrap". A field can override it with its "theme" option. // Default: "auto"
 *     emoji_data_url?: scalar|Param|null, // URL of the bundled emoji dataset used by the picker when a field sets emoji: true. Null = /bundles/nowoiconselector/emoji-data.json?v=<emoji version> (after assets:install). // Default: null
 *     debug?: bool|Param, // When true, the frontend logs all debug/info/warn messages to the console. When false, only the initial "script loaded" message is shown. // Default: false
 * }
 * @psalm-type UxIconsConfig = array{
 *     icon_dir?: scalar|Param|null, // The local directory where icons are stored. // Default: "%kernel.project_dir%/assets/icons"
 *     default_icon_attributes?: array<string, scalar|Param|null>,
 *     icon_sets?: array<string, array{ // the icon set prefix (e.g. "acme") // Default: []
 *         path?: scalar|Param|null, // The local icon set directory path. (cannot be used with 'alias')
 *         alias?: scalar|Param|null, // The remote icon set identifier. (cannot be used with 'path')
 *         icon_attributes?: array<string, scalar|Param|null>,
 *         suffixes?: array<string, array{ // The suffix name (e.g. "solid", "20-solid") // Default: []
 *             icon_attributes?: array<string, scalar|Param|null>,
 *         }>,
 *     }>,
 *     aliases?: array<string, string|Param>,
 *     iconify?: bool|array{ // Configuration for the remote icon service.
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *         on_demand?: bool|Param, // Whether to download icons "on demand". // Default: true
 *         auto_lock?: bool|Param, // Persist "on demand" icons to the local icon directory (see "icon_dir"). Recommended in dev only. Requires "on_demand" to be enabled. // Default: false
 *         endpoint?: scalar|Param|null, // The endpoint for the Iconify icons API. // Default: "https://api.iconify.design"
 *     },
 *     ignore_not_found?: bool|Param, // Ignore error when an icon is not found. Set to 'true' to fail silently. // Default: false
 * }
 * @psalm-type NowoTiptapEditorConfig = array{
 *     default_profile?: scalar|Param|null, // Profile name used when the form field omits the "config" option (form option key remains "config" for BC). // Default: "default"
 *     stylesheet?: bool|Param, // 1.7: when true the widget links tiptap-editor.css (asset package nowo_tiptap_editor, with the request attribute csp_nonce as nonce). Set false when your layout loads that file (or your own styles) itself. // Default: true
 *     html_sanitizer?: scalar|Param|null, // Optional service id implementing TiptapHtmlSanitizerInterface, or the special value "allowlist" for the built-in allowlist sanitizer. Null (default) disables server-side sanitization (BC). // Default: null
 *     profiles?: array<string, array{ // Default: []
 *         toolbar?: bool|Param, // When true, the frontend shows a compact formatting toolbar (bold, lists, undo, etc.). // Default: true
 *         min_height?: scalar|Param|null, // Default CSS min-height for the editor surface (e.g. 240px, 12rem). // Default: "240px"
 *         form_theme?: scalar|Param|null, // Base Symfony form layout (must match twig.form_themes in your app). // Default: "form_div_layout.html.twig"
 *         debug?: bool|Param, // When true, the browser console receives detailed logs from the bundle script. // Default: false
 *         variant?: scalar|Param|null, // Editor UX preset: default, simple, notion, agent, headless (see EditorVariant). // Default: "default"
 *         toolbar_display?: "text"|"icon"|Param, // 1.7: toolbar buttons as text glyphs (text, 1.x look) or icons (icon: built-in SVG or the host <template data-tiptap-icon> markup); both get translated aria-label / title. // Default: "text"
 *         theme?: scalar|Param|null, // Chrome palette: light, dark, or auto (follows prefers-color-scheme). // Default: "light"
 *     }>,
 *     ...<string, mixed>
 * }
 * @psalm-type NowoCkeditor5EditorConfig = array{
 *     default_profile?: scalar|Param|null, // Profile name used when the form field omits the "config" option (form option key remains "config" for BC). // Default: "default"
 *     html_sanitizer?: scalar|Param|null, // Optional service id implementing Ckeditor5HtmlSanitizerInterface, or a built-in: "allowlist" (YouTube/Vimeo iframes kept as src only) or "strict" (same sanitizer, every iframe dropped). Null (default) disables server-side sanitization (BC). // Default: null
 *     lazy_load?: bool|Param, // Default for nowo_ckeditor5_editor_script(): when true, render the small lazy loader that injects the full editor build only once an editor becomes visible (dialog opened, panel expanded, scrolled into view). False (default) renders the full build eagerly (BC). // Default: false
 *     profiles?: array<string, array{ // Default: []
 *         toolbar?: bool|Param, // When true, CKEditor shows its toolbar (preset still controls which buttons are available). // Default: true
 *         min_height?: scalar|Param|null, // Default CSS min-height for the editable region wrapper (e.g. 240px, 12rem). // Default: "240px"
 *         form_theme?: scalar|Param|null, // Base Symfony form layout (must match twig.form_themes in your app). // Default: "form_div_layout.html.twig"
 *         debug?: bool|Param, // When true, the browser console receives detailed logs from the bundle script. // Default: false
 *         preset?: scalar|Param|null, // Editor feature preset: standard, simple, minimal, emoji, typography, variables (plugins + toolbar). Use upload_url with preset standard for server-side image uploads. // Default: "standard"
 *         theme?: scalar|Param|null, // Chrome palette for the demo/widget wrapper: light, dark, or auto (EditorTheme). // Default: "light"
 *         chrome?: scalar|Param|null, // Editor frame: utilities (default: Bootstrap-style utility classes, today's markup) or tokens (frame, toolbar, panels and content typography from the UiKit --nowo-ui-* tokens, dark mode included; EditorChrome). // Default: "utilities"
 *         upload_url?: scalar|Param|null, // POST endpoint URL for image uploads (CKEditor SimpleUploadAdapter). Empty disables uploads. // Default: null
 *     }>,
 *     ...<string, mixed>
 * }
 * @psalm-type NowoTagInputConfig = array{
 *     value_format?: "array"|"string"|Param, // Default: "array"
 *     trim?: bool|Param, // Default: true
 *     pattern?: scalar|Param|null, // Regex source without delimiters (shared with the Tagify client); must compile. // Default: null
 *     whitelist?: list<scalar|Param|null>,
 *     duplicates?: bool|Param, // Default: false
 *     max_tags?: int|Param, // Maximum tags accepted from the client (fail-closed on overflow). // Default: 50
 *     dropdown_enabled?: bool|Param, // Default: true
 *     placeholder?: scalar|Param|null, // Default placeholder: a translation key or literal text, translated with the field translation_domain. Empty string disables it. // Default: "tag.placeholder"
 *     form_theme?: "form_div_layout.html.twig"|"form_table_layout.html.twig"|"bootstrap_5_layout.html.twig"|"bootstrap_5_horizontal_layout.html.twig"|"bootstrap_4_layout.html.twig"|"bootstrap_4_horizontal_layout.html.twig"|"bootstrap_3_layout.html.twig"|"bootstrap_3_horizontal_layout.html.twig"|"foundation_5_layout.html.twig"|"foundation_6_layout.html.twig"|"tailwind_2_layout.html.twig"|Param, // Default: "form_div_layout.html.twig"
 * }
 * @psalm-type NowoSlideToConfirmConfig = array{
 *     default_profile?: scalar|Param|null, // Name of the profile used when the form option profile is omitted. // Default: "default"
 *     translation_domain?: scalar|Param|null, // Default translation domain for slider texts (bundle uses NowoSlideToConfirmBundle). // Default: "NowoSlideToConfirmBundle"
 *     form_theme?: "form_div_layout.html.twig"|"form_table_layout.html.twig"|"bootstrap_5_layout.html.twig"|"bootstrap_5_horizontal_layout.html.twig"|"bootstrap_4_layout.html.twig"|"bootstrap_4_horizontal_layout.html.twig"|"bootstrap_3_layout.html.twig"|"bootstrap_3_horizontal_layout.html.twig"|"foundation_5_layout.html.twig"|"foundation_6_layout.html.twig"|"tailwind_2_layout.html.twig"|Param, // Base form layout template. Must match a supported Symfony form theme (e.g. bootstrap_5_layout.html.twig). // Default: "form_div_layout.html.twig"
 *     debug?: bool|Param, // When true, the frontend logs debug messages to the console. // Default: false
 *     profiles?: array<string, array{ // Default: {"default":{"text":"form.slide_to_confirm","confirmed_text":"form.confirmed","hint":"form.hint.default","variant":"default","threshold":0.85,"submit_on_confirm":true,"reset_on_release":true},"danger":{"text":"form.slide_to_delete","confirmed_text":"form.deleted","hint":"form.hint.danger","variant":"danger","threshold":0.92,"submit_on_confirm":true,"reset_on_release":true},"payment":{"text":"form.slide_to_pay","confirmed_text":"form.paid","hint":"form.hint.payment","variant":"payment","threshold":0.9,"submit_on_confirm":true,"reset_on_release":true},"legal":{"text":"form.slide_to_agree","confirmed_text":"form.agreed","hint":"form.hint.legal","variant":"legal","threshold":0.95,"submit_on_confirm":true,"reset_on_release":true},"publish":{"text":"form.slide_to_publish","confirmed_text":"form.published","hint":"form.hint.publish","variant":"success","threshold":0.85,"submit_on_confirm":true,"reset_on_release":true},"gate":{"text":"form.slide_to_unlock","confirmed_text":"form.unlocked","hint":"form.hint.gate","variant":"default","threshold":0.85,"submit_on_confirm":false,"reset_on_release":false}}
 *         text?: scalar|Param|null, // Default: "form.slide_to_confirm"
 *         confirmed_text?: scalar|Param|null, // Default: "form.confirmed"
 *         hint?: scalar|Param|null, // Default: "form.hint.default"
 *         variant?: scalar|Param|null, // Default: "default"
 *         threshold?: float|Param, // Default: 0.85
 *         submit_on_confirm?: bool|Param, // Default: true
 *         reset_on_release?: bool|Param, // Default: true
 *     }>,
 * }
 * @psalm-type TwigComponentConfig = array{
 *     defaults?: array<string, Param|string|array{ // Default: []
 *         template_directory?: scalar|Param|null, // Default: "components"
 *         name_prefix?: scalar|Param|null, // Default: ""
 *     }>,
 *     anonymous_template_directory?: scalar|Param|null, // Defaults to `components`
 *     profiler?: bool|array{ // Enables the profiler for Twig Component
 *         enabled?: bool|Param, // Default: "%kernel.debug%"
 *         collect_components?: bool|Param, // Collect components instances // Default: true
 *     },
 * }
 * @psalm-type LiveComponentConfig = array{
 *     secret?: scalar|Param|null, // The secret used to compute fingerprints and checksums // Default: "%kernel.secret%"
 *     fetch_credentials?: "same-origin"|"include"|"omit"|Param, // The default fetch credentials mode for all Live Components ('same-origin', 'include', 'omit') // Default: "same-origin"
 * }
 * @psalm-type TwigExtraConfig = array{
 *     cache?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     html?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *     },
 *     markdown?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     intl?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     cssinliner?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     inky?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: false
 *     },
 *     string?: bool|array{
 *         enabled?: bool|Param, // Resolved at compile time // Default: true
 *     },
 *     commonmark?: array{
 *         renderer?: array{ // Array of options for rendering HTML.
 *             block_separator?: scalar|Param|null,
 *             inner_separator?: scalar|Param|null,
 *             soft_break?: scalar|Param|null,
 *         },
 *         html_input?: "strip"|"allow"|"escape"|Param, // How to handle HTML input.
 *         allow_unsafe_links?: bool|Param, // Remove risky link and image URLs by setting this to false. // Default: true
 *         max_nesting_level?: int|Param, // The maximum nesting level for blocks. // Default: 9223372036854775807
 *         max_delimiters_per_line?: int|Param, // The maximum number of strong/emphasis delimiters per line. // Default: 9223372036854775807
 *         slug_normalizer?: array{ // Array of options for configuring how URL-safe slugs are created.
 *             instance?: mixed,
 *             max_length?: int|Param, // Default: 255
 *             unique?: mixed,
 *         },
 *         commonmark?: array{ // Array of options for configuring the CommonMark core extension.
 *             enable_em?: bool|Param, // Default: true
 *             enable_strong?: bool|Param, // Default: true
 *             use_asterisk?: bool|Param, // Default: true
 *             use_underscore?: bool|Param, // Default: true
 *             unordered_list_markers?: list<scalar|Param|null>,
 *         },
 *         ...<string, mixed>
 *     },
 * }
 * @psalm-type ConfigType = array{
 *     imports?: ImportsConfig,
 *     parameters?: ParametersConfig,
 *     services?: ServicesConfig,
 *     router?: RouterConfig,
 *     cache?: CacheConfig,
 *     asset?: AssetConfig,
 *     validation?: ValidationConfig,
 *     translation?: TranslationConfig,
 *     html_sanitizer?: HtmlSanitizerConfig,
 *     type_info?: TypeInfoConfig,
 *     property_access?: PropertyAccessConfig,
 *     property_info?: PropertyInfoConfig,
 *     asset_mapper?: AssetMapperConfig,
 *     http_client?: HttpClientConfig,
 *     framework?: FrameworkConfig,
 *     twig?: TwigConfig,
 *     pentatrion_vite?: PentatrionViteConfig,
 *     stimulus?: StimulusConfig,
 *     cropperjs?: CropperjsConfig,
 *     a2lix_translation_form?: A2lixTranslationFormConfig,
 *     nowo_form_kit?: NowoFormKitConfig,
 *     nowo_ui_kit?: NowoUiKitConfig,
 *     nowo_select_all_choice?: NowoSelectAllChoiceConfig,
 *     fos_ck_editor?: FosCkEditorConfig,
 *     nowo_otp_input?: NowoOtpInputConfig,
 *     nowo_phone_input?: NowoPhoneInputConfig,
 *     nowo_password_toggle?: NowoPasswordToggleConfig,
 *     nowo_password_strength?: NowoPasswordStrengthConfig,
 *     nowo_icon_selector?: NowoIconSelectorConfig,
 *     ux_icons?: UxIconsConfig,
 *     nowo_tiptap_editor?: NowoTiptapEditorConfig,
 *     nowo_ckeditor5_editor?: NowoCkeditor5EditorConfig,
 *     nowo_tag_input?: NowoTagInputConfig,
 *     nowo_slide_to_confirm?: NowoSlideToConfirmConfig,
 *     twig_component?: TwigComponentConfig,
 *     live_component?: LiveComponentConfig,
 *     twig_extra?: TwigExtraConfig,
 *     "when@dev"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         asset_mapper?: AssetMapperConfig,
 *         http_client?: HttpClientConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         pentatrion_vite?: PentatrionViteConfig,
 *         sensiolabs_typescript?: SensiolabsTypescriptConfig,
 *         debug?: DebugConfig,
 *         web_profiler?: WebProfilerConfig,
 *         nowo_hot_reload?: NowoHotReloadConfig,
 *         nowo_twig_inspector?: NowoTwigInspectorConfig,
 *         stimulus?: StimulusConfig,
 *         cropperjs?: CropperjsConfig,
 *         a2lix_translation_form?: A2lixTranslationFormConfig,
 *         nowo_form_kit?: NowoFormKitConfig,
 *         nowo_ui_kit?: NowoUiKitConfig,
 *         nowo_select_all_choice?: NowoSelectAllChoiceConfig,
 *         fos_ck_editor?: FosCkEditorConfig,
 *         nowo_otp_input?: NowoOtpInputConfig,
 *         nowo_phone_input?: NowoPhoneInputConfig,
 *         nowo_password_toggle?: NowoPasswordToggleConfig,
 *         nowo_password_strength?: NowoPasswordStrengthConfig,
 *         nowo_icon_selector?: NowoIconSelectorConfig,
 *         ux_icons?: UxIconsConfig,
 *         nowo_tiptap_editor?: NowoTiptapEditorConfig,
 *         nowo_ckeditor5_editor?: NowoCkeditor5EditorConfig,
 *         nowo_tag_input?: NowoTagInputConfig,
 *         nowo_slide_to_confirm?: NowoSlideToConfirmConfig,
 *         twig_component?: TwigComponentConfig,
 *         live_component?: LiveComponentConfig,
 *         twig_extra?: TwigExtraConfig,
 *     },
 *     "when@prod"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         asset_mapper?: AssetMapperConfig,
 *         http_client?: HttpClientConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         pentatrion_vite?: PentatrionViteConfig,
 *         stimulus?: StimulusConfig,
 *         cropperjs?: CropperjsConfig,
 *         a2lix_translation_form?: A2lixTranslationFormConfig,
 *         nowo_form_kit?: NowoFormKitConfig,
 *         nowo_ui_kit?: NowoUiKitConfig,
 *         nowo_select_all_choice?: NowoSelectAllChoiceConfig,
 *         fos_ck_editor?: FosCkEditorConfig,
 *         nowo_otp_input?: NowoOtpInputConfig,
 *         nowo_phone_input?: NowoPhoneInputConfig,
 *         nowo_password_toggle?: NowoPasswordToggleConfig,
 *         nowo_password_strength?: NowoPasswordStrengthConfig,
 *         nowo_icon_selector?: NowoIconSelectorConfig,
 *         ux_icons?: UxIconsConfig,
 *         nowo_tiptap_editor?: NowoTiptapEditorConfig,
 *         nowo_ckeditor5_editor?: NowoCkeditor5EditorConfig,
 *         nowo_tag_input?: NowoTagInputConfig,
 *         nowo_slide_to_confirm?: NowoSlideToConfirmConfig,
 *         twig_component?: TwigComponentConfig,
 *         live_component?: LiveComponentConfig,
 *         twig_extra?: TwigExtraConfig,
 *     },
 *     "when@test"?: array{
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         router?: RouterConfig,
 *         cache?: CacheConfig,
 *         asset?: AssetConfig,
 *         validation?: ValidationConfig,
 *         translation?: TranslationConfig,
 *         html_sanitizer?: HtmlSanitizerConfig,
 *         type_info?: TypeInfoConfig,
 *         property_access?: PropertyAccessConfig,
 *         property_info?: PropertyInfoConfig,
 *         asset_mapper?: AssetMapperConfig,
 *         http_client?: HttpClientConfig,
 *         framework?: FrameworkConfig,
 *         twig?: TwigConfig,
 *         pentatrion_vite?: PentatrionViteConfig,
 *         sensiolabs_typescript?: SensiolabsTypescriptConfig,
 *         debug?: DebugConfig,
 *         web_profiler?: WebProfilerConfig,
 *         nowo_hot_reload?: NowoHotReloadConfig,
 *         nowo_twig_inspector?: NowoTwigInspectorConfig,
 *         stimulus?: StimulusConfig,
 *         cropperjs?: CropperjsConfig,
 *         a2lix_translation_form?: A2lixTranslationFormConfig,
 *         nowo_form_kit?: NowoFormKitConfig,
 *         nowo_ui_kit?: NowoUiKitConfig,
 *         nowo_select_all_choice?: NowoSelectAllChoiceConfig,
 *         fos_ck_editor?: FosCkEditorConfig,
 *         nowo_otp_input?: NowoOtpInputConfig,
 *         nowo_phone_input?: NowoPhoneInputConfig,
 *         nowo_password_toggle?: NowoPasswordToggleConfig,
 *         nowo_password_strength?: NowoPasswordStrengthConfig,
 *         nowo_icon_selector?: NowoIconSelectorConfig,
 *         ux_icons?: UxIconsConfig,
 *         nowo_tiptap_editor?: NowoTiptapEditorConfig,
 *         nowo_ckeditor5_editor?: NowoCkeditor5EditorConfig,
 *         nowo_tag_input?: NowoTagInputConfig,
 *         nowo_slide_to_confirm?: NowoSlideToConfirmConfig,
 *         twig_component?: TwigComponentConfig,
 *         live_component?: LiveComponentConfig,
 *         twig_extra?: TwigExtraConfig,
 *     },
 *     ...<string, ExtensionType|array{ // extra keys must follow the when@%env% pattern or match an extension alias
 *         imports?: ImportsConfig,
 *         parameters?: ParametersConfig,
 *         services?: ServicesConfig,
 *         ...<string, ExtensionType>,
 *     }>
 * }
 */
final class App
{
    /**
     * @param ConfigType $config
     *
     * @psalm-return ConfigType
     */
    public static function config(array $config): array
    {
        /** @var ConfigType $config */
        $config = AppReference::config($config);

        return $config;
    }
}

namespace Symfony\Component\Routing\Loader\Configurator;

/**
 * This class provides array-shapes for configuring the routes of an application.
 *
 * Example:
 *
 *     ```php
 *     // config/routes.php
 *     namespace Symfony\Component\Routing\Loader\Configurator;
 *
 *     return Routes::config([
 *         'controllers' => [
 *             'resource' => 'routing.controllers',
 *         ],
 *     ]);
 *     ```
 *
 * @psalm-type RouteConfig = array{
 *     path: string|array<string,string>,
 *     controller?: string,
 *     template?: string,
 *     redirect_to_route?: string,
 *     redirect_to?: string,
 *     methods?: string|list<string>,
 *     requirements?: array<string,string>,
 *     defaults?: array<string,mixed>,
 *     options?: array<string,mixed>,
 *     host?: string|array<string,string>,
 *     schemes?: string|list<string>,
 *     condition?: string,
 *     add_condition?: string,
 *     locale?: string,
 *     format?: string,
 *     utf8?: bool,
 *     stateless?: bool,
 *     firewall?: string,
 * }
 * @psalm-type ImportConfig = array{
 *     resource: string,
 *     type?: string,
 *     exclude?: string|list<string>,
 *     prefix?: string|array<string,string>,
 *     name_prefix?: string,
 *     trailing_slash_on_root?: bool,
 *     controller?: string,
 *     methods?: string|list<string>,
 *     requirements?: array<string,string>,
 *     defaults?: array<string,mixed>,
 *     options?: array<string,mixed>,
 *     host?: string|array<string,string>,
 *     schemes?: string|list<string>,
 *     condition?: string,
 *     add_condition?: string,
 *     locale?: string,
 *     format?: string,
 *     utf8?: bool,
 *     stateless?: bool,
 *     firewall?: string,
 * }
 * @psalm-type AliasConfig = array{
 *     alias: string,
 *     deprecated?: array{package:string, version:string, message?:string},
 * }
 * @psalm-type RoutesConfig = array{
 *     "when@dev"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@prod"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     "when@test"?: array<string, RouteConfig|ImportConfig|AliasConfig>,
 *     ...<string, RouteConfig|ImportConfig|AliasConfig>
 * }
 */
final class Routes
{
    /**
     * @param RoutesConfig $config
     *
     * @psalm-return RoutesConfig
     */
    public static function config(array $config): array
    {
        return $config;
    }
}
