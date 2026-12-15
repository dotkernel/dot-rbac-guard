<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Event;

use ArrayAccess;
use Dot\Event\Event;

/**
 * @template TTarget of object|string|null
 * @template TParams of array|ArrayAccess|object
 * @extends Event<TTarget, TParams>
 */
class AuthorizationEvent extends Event
{
    public const EVENT_BEFORE_AUTHORIZATION = 'event.beforeAuthorization';
    public const EVENT_AFTER_AUTHORIZATION  = 'event.afterAuthorization';

    public const EVENT_FORBIDDEN = 'event.authorization.forbidden';

    /** Event parameter: the server request. Each event has it. */
    public const string PARAM_REQUEST = 'request';
    /** Event parameter: the authorization service. Each event has it. */
    public const string PARAM_AUTHORIZATION_SERVICE = 'authorizationService';
    /** Event parameter: the result of the guards. Only the after authorization event has it. */
    public const string PARAM_AUTHORIZED = 'authorized';
    /** Event parameter: the forbidden error. Only the forbidden event has it. */
    public const string PARAM_ERROR = 'error';
}
