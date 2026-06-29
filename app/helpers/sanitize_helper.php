<?php

function clean($value)
{
    return htmlspecialchars(strip_tags(trim($value ?? '')), ENT_QUOTES, 'UTF-8');
}

function clean_number($value)
{
    return preg_replace('/[^0-9]/', '', $value ?? '');
}

function clean_decimal($value)
{
    return preg_replace('/[^0-9\.\-]/', '', $value ?? '');
}

function input($key)
{
    return clean($_POST[$key] ?? '');
}

function get($key)
{
    return clean($_GET[$key] ?? '');
}