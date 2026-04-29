<?php

namespace Sminnee\ApiKey;

use LogicException;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\HTTPResponse_Exception;
use SilverStripe\Control\Middleware\HTTPMiddleware;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Security\IdentityStore;

/**
 * HTTP middleware that authenticates requests using an API key header.
 * If a valid API key is found, the corresponding member is logged in
 * for the duration of the request.
 */
class ApiKeyRequestMiddleware implements HTTPMiddleware
{
    public function process(HTTPRequest $request, callable $delegate): mixed
    {
        $headerName = Config::inst()->get(self::class, 'header_name');
        $key = $request->getHeader($headerName);
        if ($key) {
            $matchingKey = null;
            try {
                $matchingKey = MemberApiKey::findByKey($key);
            } catch (LogicException $e) {
                // Swallow database corruption errors gracefully
            }

            if (!$matchingKey) {
                throw new HTTPResponse_Exception("Bad X-API-Key", 400);
            }

            Injector::inst()->get(IdentityStore::class)->logIn($matchingKey->Member(), false, $request);

            $matchingKey->markUsed();
        }

        return $delegate($request);
    }
}
