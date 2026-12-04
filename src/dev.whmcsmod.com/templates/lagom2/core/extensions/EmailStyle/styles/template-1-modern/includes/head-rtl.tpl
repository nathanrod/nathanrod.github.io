<style>
.main-content .h1,.main-content h1 {
    font-size: {$cssVars['--font-size-h3']};

font-weight: {$cssVars['--font-weight-h3']};

line-height: {$cssVars['--line-height-h3']};

color: {$cssVars['--text-heading-color']};

margin-bottom:24px
}

.main-content .h2,.main-content h2 {
font-size: {$cssVars['--font-size-h4']};

font-weight: {$cssVars['--font-weight-h3']};

line-height: {$cssVars['--line-height-h4']};

color: {$cssVars['--text-heading-color']};

margin-bottom:24px
}

.main-content .h3,.main-content h3 {
font-size: {$cssVars['--font-size-h5']};

font-weight: {$cssVars['--font-weight-h5']};

line-height: {$cssVars['--line-height-h5']};

color: {$cssVars['--text-heading-color']};

margin-bottom:24px
}

.main-content .h4,.main-content h4 {
font-size: {$cssVars['--font-size-h6']};

font-weight: {$cssVars['--font-weight-h6']};

line-height: {$cssVars['--line-height-h6']};

color: {$cssVars['--text-heading-color']};

margin-bottom:24px
}

.main-content p,.main-content ul,.main-content ul li {
margin-top: 8px;
margin-bottom: 8px;
color: {$cssVars['--text-body-color']};

font-size: {$cssVars['--font-size-base']};

line-height: {$cssVars['--line-height-base']}}

.main-content p+table {
margin-top: 24px
}

.main-content table,.main-content td,.main-content th {
color: {$cssVars['--text-body-color']};

font-size: {$cssVars['--font-size-base']};

line-height: {$cssVars['--line-height-base']}}

.main-content b,.main-content strong {
font-weight: {$cssVars['--font-weight-h3']};

color: {$cssVars['--text-heading-color']}}

.main-content a,.main-content a:link {
color: {$cssVars['--link-color']}}
</style><style>
.main-content,.main-content a,.main-content p,.main-content td,.main-content th,.main-content ul,.main-content ul li {
    text-align: right
}

.main-content {
    background-color: {$cssVars['--ui-block-bg']};

border-bottom-right-radius: {$cssVars['--border-radius-base']}!important;border-bottom-left-radius: {$cssVars['--border-radius-base']}!important;border-collapse:separate;text-align:right!important
}

.main-content h1,.main-content h2,.main-content h3,.main-content h4 {
margin-bottom: 16px
}

.main-content table {
margin-top: 16px!important;
margin-bottom: 0;
text-align: right!important
}

.main-content table+table {
margin-top: 0!important
}

.main-content table table {
margin-top: 0!important;
margin-bottom: 0!important
}

.main-content table:last-of-type {
margin-bottom: 0!important
}

.main-content table+p {
margin-top: 24px
}

.main-content .small-padding.small-10.large-10 table tr th {
padding-top: 8px!important;
padding-bottom: 8px!important
}

.main-content .button {
margin-top: 24px!important;
margin-bottom: 24px!important
}

.main-content .button table {
margin-top: 0!important;
margin-bottom: 0!important
}

.main-content .button+p {
margin-top: 24px
}

.main-content p {
margin-top: 8px;
margin-bottom: 8px
}

.main-content p+p {
margin-top: 0
}

.main-content p+table {
margin-top: 16px!important
}

.main-content .p-t-b {
padding-top: 32px;
padding-bottom: 32px
}

.main-content table tbody,.main-content table tbody td,.main-content table tbody th,.main-content table tbody tr {
text-align: right!important
}

.main-content table p,.main-content table span {
text-align: right
}

.main-content .button {
line-height: {$cssVars['--btn-base-line-height']};

background: {$cssVars['--btn-primary-bg']};

border:none;border-radius: {$cssVars['--border-radius-base']};

font-size: {$cssVars['--btn-lg-font-size']};

border-collapse:separate;vertical-align:middle;text-align:center!important;overflow:hidden;min-width:158px;font-weight: {$cssVars['--btn-lg-font-weight']}!important;color: {$cssVars['--btn-primary-color']}!important;transition: {$cssVars['--transition-base']}}

.main-content .button a {
display: inline-block!important;
line-height: 22px;
background: {$cssVars['--btn-primary-bg']};

border: {$cssVars['--border-radius-base']};

text-align:center!important;font-weight: {$cssVars['--btn-lg-font-weight']}!important;text-decoration:none!important;transition: {$cssVars['--transition-base']};

color: {$cssVars['--btn-primary-color']}!important
}

.main-content .button a:hover {
text-decoration: none!important;
background: {$cssVars['--btn-primary-hover-bg']}!important
}

.main-content .button:hover {
background: {$cssVars['--btn-primary-hover-bg']}!important
}

.main-content .button table {
height: {$cssVars['--ui-height-lg']};

padding: {$cssVars['--ui-padding-base-v']} {$cssVars['--ui-padding-lg-h']};

text-align:center!important;width:100%;transition: {$cssVars['--transition-base']};

color: {$cssVars['--btn-primary-color']}!important
}

.main-content .button table tr {
text-align: center!important;
width: 100%;
transition: {$cssVars['--transition-base']};

color: {$cssVars['--btn-primary-color']}!important
}

.main-content .button table tr td {
height: {$cssVars['--ui-height-lg']};

vertical-align:middle;text-align:center!important;border:0!important;width:100%;transition: {$cssVars['--transition-base']};

color: {$cssVars['--btn-primary-color']}!important
}

.main-content .button table:hover {
background: {$cssVars['--btn-primary-hover-bg']}!important
}

.button table:hover td,.main-content .button table:hover tr {
background: {$cssVars['--btn-primary-hover-bg']}!important
}

.main-content .button.large table {
height: {$cssVars['--ui-height-lg']};

padding: {$cssVars['--ui-padding-base-v']} {$cssVars['--ui-padding-lg-h']};

text-align:center!important;width:100%!important
}

.main-content .button.large table tr {
text-align: center!important
}

.main-content .button.large table tr td {
height: {$cssVars['--ui-height-lg']};

vertical-align:middle;text-align:center!important
}

.main-content .button:not(.expanded) table {
width: 100%!important
}

.main-content .button:not(.expanded) td {
width: 100%!important
}

.main-content .button:not(.expanded) td a {
width: auto!important;
white-space: nowrap;
word-break: keep-all!important
}

@media only screen and (max-width:596px) {
.main-content .columns.m-w-2 {
padding-right: 0!important;
padding-left: 0!important;
width: 0!important
}

.main-content .columns.small-10:not(.small-padding) {
padding-right: 0!important;
padding-left: 0!important
}

.main-content .columns.small-10.small-padding {
padding-right: 16px!important;
padding-left: 16px!important
}

.main-content .columns.p-t-b {
width: auto!important;
padding-right: 0!important;
padding-left: 0!important
}

.main-content .wrapper-inner {
padding-right: 24px!important;
padding-left: 24px!important
}

.main-content .p-t-b {
padding-top: 8px;
padding-bottom: 24px
}}

@media only screen and (max-width:345px) {
.main-content table.p-2x .small-padding.small-10.large-10 table tr th {
padding-right: 16px!important;
padding-left: 16px!important
}}
</style><style>
ul {
    direction: rtl!important;
    text-align: right!important;
    padding: 0
}

li {
    list-style-position: inside!important;
    text-align: right!important;
    direction: rtl!important
}

::marker {
    text-align: end!important;
    text-align-last: right!important;
    text-align: right!important;
    direction: rtl!important
}

.main-content {
    border-top-width: 0!important;
    border-right-width: 1px!important;
    border-bottom-width: 1px!important;
    border-left-width: 1px!important;
    border-style: solid!important;
    border-color: {$cssVars['--gray-lighter-4']}!important;width:100%!important;border-bottom-right-radius: {$cssVars['--border-radius-base']}!important;border-bottom-left-radius: {$cssVars['--border-radius-base']}!important
}

@media only screen and (max-width:768px) {
.large-4 {
    padding-left: 16px!important
}

.large-8 {
    padding-right: 16px!important
}

.wrapper-inner {
    padding-left: 16px!important;
    padding-right: 16px!important
}}

@media only screen and (max-width:596px) {
    .main-content .wrapper-inner {
        padding-right: 24px!important;
        padding-left: 24px!important
    }

    .main-content .m-w-2.small-1.large-1.columns {
        padding-right: 0!important;
        padding-left: 0!important;
        width: 0!important
    }

    .main-content .p-t-b.small-10.large-10.columns {
        width: auto!important;
        padding-right: 0!important;
        padding-left: 0!important
    }

    table.body .header table.container .hide-for-large {
        display: none!important
    }

    table.body {
        text-align: right!important
    }

    table.body td.center {
        text-align: right!important
    }

    .header {
        text-align: right!important
    }

    .header tbody {
        text-align: right!important
    }

    .header tbody tr {
        text-align: right!important
    }

    .header .wrapper-inner {
        text-align: right!important
    }

    .header .wrapper-inner .container,.header .wrapper-inner .row {
        text-align: right!important
    }

    .header .wrapper-inner tbody,.header .wrapper-inner td,.header .wrapper-inner th,.header .wrapper-inner tr {
        text-align: right!important;
        width: 100%!important
    }

    .header .wrapper-inner>* {
        text-align: right!important;
        width: 100%!important
    }

    .header .wrapper-inner .logo {
        text-align: right!important;
        margin-left: 0!important;
        margin-right: 0!important;
        width: 100%!important
    }

    .header .wrapper-inner .logo table {
        width: 100%!important
    }

    .header .wrapper-inner img {
        margin: 0!important;
        float: right!important;
        text-align: right!important;
        max-width: 150px!important
    }

    .header .wrapper-inner p {
        text-align: right!important
    }

    .header .collapse>tbody {
        text-align: right!important
    }

    .header .collapse>tbody>tr {
        display: table;
        width: 100%;
        text-align: right!important
    }

    .header .row .large-8.order-2 {
        display: table-row!important
    }

    .header .row .large-4.order-1 {
        display: table-caption!important;
        text-align: right!important;
        margin-bottom: 16px!important
    }

    .header .row .large-8 {
        display: table-row!important
    }

    .header .row .large-4 {
        display: table-caption!important;
        text-align: right!important;
        margin-bottom: 16px!important
    }

    .header .collapse>tbody>tr .order-1 table {
        text-align: right!important
    }

    .header .collapse>tbody>tr .order-1 table>tbody>tr {
        text-align: right!important
    }

    .header .collapse>tbody>tr .order-1 table>tbody>tr th {
        text-align: right!important
    }

    .header .collapse .menu>tbody>tr {
        width: 100%;
        text-align: right!important
    }

    .header .wrapper-inner .order-2 th {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header .wrapper-inner .order-1 th {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header .order-2 td {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header .order-1 td {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header .order-2 th {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header .order-1 th {
        display: inline-block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header th {
        display: block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header td {
        display: block!important;
        width: 100%!important;
        text-align: right!important
    }

    .header p {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical {
        text-align: right!important;
        margin-bottom: 8px!important;
        width: 100%!important
    }

    .footer .wrapper-inner .container .menu.small-vertica tbody {
        width: 100%!important
    }

    .footer .wrapper-inner .container .menu.small-vertical th {
        width: 100%!important;
        display: inline-block!important
    }

    .footer .wrapper-inner .container .menu.small-vertical a {
        display: block!important;
        width: 100%!important
    }

    .footer .wrapper-inner .container .menu.small-vertical tr {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical td {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical table {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical table td {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical .menu-item {
        padding-bottom: 0!important;
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.small-vertical .menu-item a {
        text-align: right!important
    }

    .footer .wrapper-inner .container .menu.social {
        text-align: right!important;
        margin-left: auto!important
    }

    .footer .wrapper-inner .container p {
        text-align: right!important
    }

    .footer .wrapper-inner .container {
        text-align: right!important
    }

    .footer .wrapper-inner table.container {
        padding-right: 0!important;
        padding-left: 0!important
    }

    .footer .wrapper-inner .container .menu {
        text-align: right!important
    }

    .footer .wrapper-inner table.menu td,table.menu th {
        display: table-cell!important;
        text-align: right!important;
        width: unset!important
    }

    table.row table {
        width: 100%!important
    }

    table.row .button {
        width: auto!important
    }

    .footer .wrapper-inner .container tbody tr td .menu.social {
        margin-left: auto!important;
        margin-right: 0!important
    }

    .wrapper.secondary .wrapper-inner .menu {
        text-align: right!important;
        margin-left: auto!important;
        margin-right: 0!important;
        float: right!important
    }

    .wrapper.secondary .row .order-2 {
        display: table-row!important
    }

    .wrapper.secondary .row .order-1 {
        display: table-caption!important;
        text-align: right!important;
        margin-right: 0!important
    }

    .wrapper.secondary .order-1 table {
        text-align: right!important
    }

    .wrapper.secondary .order-1 table>tbody>tr {
        text-align: right!important
    }

    .wrapper.secondary .order-1 table>tbody>tr th {
        text-align: right!important
    }

    .collapse {
        text-align: right!important
    }

    .wrapper.secondary .menu td {
        float: right!important
    }

    .wrapper.secondary .menu th {
        float: right!important
    }

    .wrapper.secondary .menu table tbody {
        float: right
    }

    .wrapper.secondary .collapse>tbody {
        text-align: right!important
    }

    .wrapper.secondary .collapse>tbody>tr {
        display: table;
        width: 100%;
        text-align: right!important
    }

    .wrapper.secondary th.small-12.order-2 {
        display: table-row!important
    }

    .wrapper.secondary .collapse>tbody>tr th.small-12.order-1 {
        display: table-caption!important;
        text-align: right!important
    }

    .wrapper.secondary .collapse>tbody>tr .order-1 table {
        text-align: right!important
    }

    .wrapper.secondary .collapse>tbody>tr .order-1 table>tbody>tr {
        text-align: right!important
    }

    .wrapper.secondary .collapse>tbody>tr .order-1 table>tbody>tr th {
        text-align: right!important
    }

    .wrapper.secondary .collapse>tbody>tr .order-1 table>tbody>tr th p a {
        text-align: right!important
    }

    .wrapper.secondary .collapse .menu>tbody>tr {
        width: 100%;
        text-align: right!important
    }

    .wrapper.secondary .order-1>* {
        width: 100%!important;
        text-align: right!important
    }

    .wrapper.secondary .order-1 a {
        display: block!important;
        width: 100%!important;
        text-align: right!important
    }

    .wrapper.border-top {
        width: 90%!important
    }

    table.container {
        width: 90%!important
    }

    .wrapper.secondary .row .order-2 {
        margin-right: 0!important
    }

    .footer .wrapper-inner {
        padding-right: 0!important;
        padding-left: 0!important
    }

    .wrapper.secondary .wrapper-inner {
        padding-right: 0!important;
        padding-left: 0!important
    }

    .wrapper.secondary .row .order-1 {
        margin-right: 0!important
    }

    .menu.social tr {
        text-align: right!important
    }

    .social-button {
        text-align: right!important;
        display: inline-block!important
    }

    .wrapper.secondary .row table.menu th.social-button {
        text-align: right;
        display: inline-block!important;
        padding-right: 16px!important;
        width: 58px!important
    }

    .p-t-b {
        padding-top: 8px!important;
        padding-bottom: 24px!important
    }
}
</style>