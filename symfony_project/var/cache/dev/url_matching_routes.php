<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/avis-clients/nouveau' => [
            [['_route' => 'app_avis_nouveau', '_controller' => 'App\\Controller\\AvisController::nouveau'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'app_avis_creer', '_controller' => 'App\\Controller\\AvisController::creer'], null, ['POST' => 0], null, false, false, null],
        ],
        '/chatbot' => [[['_route' => 'app_chatbot', '_controller' => 'App\\Controller\\ChatbotController::index'], null, null, null, false, false, null]],
        '/chatbot/conversations/new' => [[['_route' => 'chatbot_new_conversation', '_controller' => 'App\\Controller\\ChatbotController::newConversation'], null, ['POST' => 0], null, false, false, null]],
        '/chatbot/conversations' => [[['_route' => 'chatbot_list_conversations', '_controller' => 'App\\Controller\\ChatbotController::listConversations'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => 'app_dashboard', '_controller' => 'App\\Controller\\DashboardController::index'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'edit_profile', '_controller' => 'App\\Controller\\ProfileController::edit'], null, null, null, false, false, null]],
        '/recommandations' => [[['_route' => 'app_recommandations', '_controller' => 'App\\Controller\\RecommandationController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/verify/email' => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], null, null, null, false, false, null]],
        '/reset-password' => [[['_route' => 'app_forgot_password_request', '_controller' => 'App\\Controller\\ResetPasswordController::request'], null, null, null, false, false, null]],
        '/reset-password/check-email' => [[['_route' => 'app_check_email', '_controller' => 'App\\Controller\\ResetPasswordController::checkEmail'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/avis-clients' => [[['_route' => 'app_avis_clients', '_controller' => 'App\\Controller\\SentimentController::index'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/chatbot(?'
                    .'|(?:/(\\d+))?(*:64)'
                    .'|/(?'
                        .'|conversations/([^/]++)(?'
                            .'|/messages(?'
                                .'|(*:112)'
                            .')'
                            .'|(*:121)'
                        .')'
                        .'|messages/([^/]++)(*:147)'
                    .')'
                .')'
                .'|/reset\\-password/reset(?:/([^/]++))?(*:193)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        64 => [[['_route' => 'app_chatbot_conversation', 'id' => null, '_controller' => 'App\\Controller\\ChatbotController::index'], ['id'], null, null, false, true, null]],
        112 => [
            [['_route' => 'chatbot_get_messages', '_controller' => 'App\\Controller\\ChatbotController::getMessages'], ['id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'chatbot_send_message', '_controller' => 'App\\Controller\\ChatbotController::sendMessage'], ['id'], ['POST' => 0], null, false, false, null],
        ],
        121 => [[['_route' => 'chatbot_delete_conversation', '_controller' => 'App\\Controller\\ChatbotController::deleteConversation'], ['id'], ['DELETE' => 0], null, false, true, null]],
        147 => [[['_route' => 'chatbot_delete_message', '_controller' => 'App\\Controller\\ChatbotController::deleteMessage'], ['id'], ['DELETE' => 0], null, false, true, null]],
        193 => [
            [['_route' => 'app_reset_password', 'token' => null, '_controller' => 'App\\Controller\\ResetPasswordController::reset'], ['token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
