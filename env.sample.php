<?php
/**
 * The base url for your community instance of cyclos. 
 */
define('BASE_URL', "https://your-cyclos-domain.com");

/* Authorization code is always: "Authorization: Basic <code>==", where
 * <code> is the string <username>:<password> encoded according to base64 ecoding.
 * Username and password must of course belong to an admin which has permission to
 * retrieve this information.
 * You can encode your string via https://www.base64encode.org/
 */
define('CYCLOS_ACCESS', "Access-Client-Token: abcd1234");

/*
 * The secret key for Google's recaptcha.
 */
define('RECAPTCHA_SECRET', 'xxx');
