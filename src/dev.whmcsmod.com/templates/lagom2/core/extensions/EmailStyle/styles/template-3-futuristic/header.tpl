<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en" {*if $rtl eq '1' } dir="rtl" {/if*}> <head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-widthinitial-scale=1">
<title></title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">

{if $rtl eq '1'}
    {include file="./includes/head-rtl.tpl"}
{else}
    {include file="./includes/head.tpl"}
{/if}
</head>

{* MAIN HEADER INSERT START *}
<body style="-moz-box-sizing:border-box;-ms-text-size-adjust:100%;-webkit-box-sizing:border-box;-webkit-text-size-adjust:100%;Margin:0;background:{$cssVars['--body-bg']};box-sizing:border-box;color:{$cssVars['--gray-darker']}!important;font-family:{$cssVars['--font-family-base']}!important;font-size:15px;font-weight:400;line-height:{$cssVars['--line-height-base']};margin:0;min-width:100%;padding:0;text-align:left;width:100%!important" role="presentation" bgcolor="{$cssVars['--body-bg-1']}">
  <span class="preheader" style="color:{$cssVars['--gray-lighter-4']};display:none!important;font-size:1px;line-height:1px;max-height:0;max-width:0;mso-hide:all!important;opacity:0;overflow:hidden;visibility:hidden"></span>

{* MAIN HEADER INSERT END *}
    {if $rtl eq '1'}
    {include file="./includes/header-rtl.tpl"}
    {else}
    {include file="./includes/header.tpl"}
    {/if}