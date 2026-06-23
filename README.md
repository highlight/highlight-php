<p align="center">
  <img width="2051" alt="docs-thumbnail" src="https://user-images.githubusercontent.com/20292680/233754540-409ee4cf-beab-46b1-b313-d2d717a87fd6.png">
</p>
<p align="center">
  <a href='http://makeapullrequest.com'><img alt='PRs Welcome' src='https://img.shields.io/badge/PRs-welcome-brightgreen.svg?style=shields'/></a>
  <a href='https://highlight.io/community'><img alt="Join Discord Community" src="https://img.shields.io/badge/discord%20community-join-blue"/></a>
  <img alt="GitHub commit activity" src="https://img.shields.io/github/commit-activity/m/highlight/highlight"/>
  <img alt="GitHub closed issues" src="https://img.shields.io/github/issues-closed/highlight/highlight"/>
</p>

<p align="center">
  <a href="https://highlight.io/docs">Docs</a> - <a href="https://highlight.io/community">Community (Support & Feedback)</a> - <a href="https://github.com/highlight/highlight/issues/new?assignees=&labels=external+bug+%2F+request&template=feature_request.md&title=">Feature request</a> - <a href="https://github.com/highlight/highlight/issues/new?assignees=&labels=external+bug+%2F+request&template=bug_report.md&title=">Bug report</a>
</p>

# [highlight.io](https://highlight.io): The open-source, fullstack monitoring platform.

highlight.io is a monitoring tool for the next generation of developers (like you!). Unlike the age-old, outdated tools out there, we aim to build a [cohesive](#we-build-a-cohesive-product), [modern](#we-build-for-todays-developer) and [fully-featured](#features) monitoring solution, something we wished WE had. And it's all open source :)

At a high level, highlight.io's feature set is:
- [Session Replay](#session-replay-understand-why-bugs-happen)
- [Error Monitoring](#error-monitoring-understand-what-bugs-are-happening)
- [Logging](#logging)

We strive to make highlight.io as easy to install as a few lines of code in any environment.

Read more about our [features](#features), [values](#our-values) and [mission](#our-mission) below, and get started at https://highlight.io today!

# Highlight PHP SDK

Below are some examples demonstrating usage of the PHP SDK:

```php
use Highlight\SDK\Common\HighlightOptions;
use Highlight\SDK\Highlight;

$projectId = '1jdkeo52';

// Use only a projectId to bootstrap Highlight
if (!Highlight::isInitialized()) {
    Highlight::init($projectId);
}

// Use a HighlightOptions instance to bootstrap Highlight
$options = HighlightOptions::builder($projectId)->build();
if (!Highlight::isInitialized()) {
    Highlight::initWithOptions($options);
}

// Use a HighlightOptions instance prepped with a serviceName to bootstrap Highlight
$options = HighlightOptions::builder($projectId)->serviceName('test-service-01')->build();

if (!Highlight::isInitialized()) {
    Highlight::initWithOptions($options);
}
```

## Laravel Integration

### Installation

```bash
composer require highlight/php-sdk
```

Register the service provider in `config/app.php`:

```php
'providers' => [
    Highlight\SDK\Framework\Laravel\HighlightServiceProvider::class,
],
```

### Configuration

Add the following to your `.env` file:

```
HIGHLIGHT_PROJECT_ID=your_project_id
HIGHLIGHT_SERVICE_NAME=your-app-name
HIGHLIGHT_ENVIRONMENT=production
HIGHLIGHT_VERSION=1.0.0
```

### Middleware

The middleware is automatically registered by the service provider. It will capture exceptions and extract highlight session/request headers from incoming requests.

### Logging

To route Laravel logs to Highlight, add the `HighlightLogHandler` to your logging configuration in `config/logging.php`:

```php
'channels' => [
    'highlight' => [
        'driver' => 'monolog',
        'handler' => Highlight\SDK\Framework\Laravel\HighlightLogHandler::class,
        'level' => env('LOG_LEVEL', 'debug'),
    ],
],
```

### Exception Recording

You can manually record exceptions using the `recordException` method:

```php
use Highlight\SDK\Highlight;

try {
    // your code
} catch (\Throwable $e) {
    Highlight::recordException($e);
    throw $e;
}
```

## Symfony Integration

### Installation

```bash
composer require highlight/php-sdk
```

Register the bundle in `config/bundles.php`:

```php
return [
    Highlight\SDK\Framework\Symfony\HighlightBundle::class => ['all' => true],
];
```

### Configuration

Add the following to your `.env` file:

```
HIGHLIGHT_PROJECT_ID=your_project_id
HIGHLIGHT_SERVICE_NAME=your-app-name
HIGHLIGHT_ENVIRONMENT=production
HIGHLIGHT_VERSION=1.0.0
```

### Middleware

The middleware is automatically registered as an event subscriber. It captures exceptions and extracts highlight session/request headers from incoming requests.

### Logging

To route Symfony logs to Highlight, add the `HighlightLogHandler` to your `config/packages/monolog.yaml`:

```yaml
monolog:
    handlers:
        highlight:
            type: service
            id: Highlight\SDK\Framework\Symfony\HighlightLogHandler
            level: info
```
