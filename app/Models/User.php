<?php

namespace App\Models;

use App\Models\Auth\User as AuthUser;

/**
 * Compatibility alias during phased modular migration.
 * Prefer referencing App\Models\Auth\User directly.
 */
class User extends AuthUser {}
