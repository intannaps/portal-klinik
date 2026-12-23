<?php

/**
 * Serverless entry point for Vercel.
 *
 * All non-static requests are rewritten here (see vercel.json),
 * and then handled by the regular Laravel front controller.
 */
require __DIR__.'/../public/index.php';
