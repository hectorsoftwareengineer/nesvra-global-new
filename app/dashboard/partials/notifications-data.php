<?php
/**
 * Single Source of Truth: Customer Notifications Data (app/dashboard/partials/notifications-data.php)
 * Shared by BOTH the header bell popup (layout-start.php) and the full inbox page (pages/notifications.php)
 * so read/unread counts, titles, categories and actions stay 100% in sync via localStorage.
 */
$nvNotifications = [
    [
        'id'       => 'NTF-9412',
        'cat'      => 'Order',
        'tone'     => 'orange',
        'title'    => 'Your order was delivered',
        'summary'  => 'Amazon Gift Card ($50.00) code is now ready in your account.',
        'body'     => 'Your Amazon Gift Card ($50.00) for order ORD-8421 has been delivered. You can reveal and copy your code anytime under Digital delivery and codes. Never share your PIN publicly.',
        'time'     => '12 mins ago',
        'group'    => 'Today',
        'unread'   => true,
        'cta'      => 'View order',
        'href'     => 'index.php?page=orders',
    ],
    [
        'id'       => 'NTF-9409',
        'cat'      => 'Security',
        'tone'     => 'blue',
        'title'    => 'New sign-in from Chrome on Windows',
        'summary'  => 'Lagos, Nigeria · If this was you, no action is needed.',
        'body'     => 'We noticed a new sign-in to your NESVRA account using Chrome on Windows near Lagos, Nigeria. If you recognize this activity, you can ignore this message. Otherwise, change your password and review active sessions right away.',
        'time'     => '1 hour ago',
        'group'    => 'Today',
        'unread'   => true,
        'cta'      => 'Review sign-in',
        'href'     => 'index.php?page=security',
    ],
    [
        'id'       => 'NTF-9404',
        'cat'      => 'Support',
        'tone'     => 'teal',
        'title'    => 'Your support ticket has a reply',
        'summary'  => 'Ticket TKT-3108 · Our team responded to your eSIM question.',
        'body'     => 'A support specialist replied to ticket TKT-3108 regarding your Europe 10 GB travel eSIM installation. Open the ticket thread to view the QR instructions and reply if you need more help.',
        'time'     => '3 hours ago',
        'group'    => 'Today',
        'unread'   => true,
        'cta'      => 'Open ticket',
        'href'     => 'index.php?page=tickets',
    ],
    [
        'id'       => 'NTF-9398',
        'cat'      => 'Promotion',
        'tone'     => 'violet',
        'title'    => 'Offer: 5% off eSIM plans',
        'summary'  => 'Save on Europe, US and Global travel data this week.',
        'body'     => 'Enjoy 5% off all regional and global travel eSIM plans through Sunday. The discount applies automatically at checkout when you purchase from the Marketplace or eSIM hub.',
        'time'     => 'Yesterday, 4:20 PM',
        'group'    => 'Yesterday',
        'unread'   => false,
        'cta'      => 'Browse eSIMs',
        'href'     => 'index.php?page=esims',
    ],
    [
        'id'       => 'NTF-9391',
        'cat'      => 'Wallet',
        'tone'     => 'emerald',
        'title'    => 'Refund processed',
        'summary'  => '$15.00 was returned to your USD wallet balance.',
        'body'     => 'A refund of $15.00 USD from cancelled order ORD-8389 has been credited back to your available USD wallet balance. Check your Wallet activity statement for the full reference.',
        'time'     => 'Yesterday, 11:05 AM',
        'group'    => 'Yesterday',
        'unread'   => false,
        'cta'      => 'View wallet',
        'href'     => 'index.php?page=wallet',
    ],
    [
        'id'       => 'NTF-9382',
        'cat'      => 'Account',
        'tone'     => 'slate',
        'title'    => 'Verification documents received',
        'summary'  => 'Your Level 2 upgrade request is now under review.',
        'body'     => 'Thank you for submitting your identity documents for Level 2 verification. Reviews usually complete within 24 hours. You will receive a notification as soon as your higher monthly limit is active.',
        'time'     => 'Nov 21, 6:48 PM',
        'group'    => 'Earlier',
        'unread'   => false,
        'cta'      => 'Check status',
        'href'     => 'index.php?page=verification',
    ],
    [
        'id'       => 'NTF-9375',
        'cat'      => 'Order',
        'tone'     => 'orange',
        'title'    => 'MTN 5GB data bundle delivered',
        'summary'  => 'Order ORD-8418 completed successfully.',
        'body'     => 'Your 5GB mobile data bundle recharge (order ORD-8418) has been confirmed by the carrier. You can view or download your receipt anytime from Receipts and invoices.',
        'time'     => 'Nov 20, 9:12 AM',
        'group'    => 'Earlier',
        'unread'   => false,
        'cta'      => 'View receipts',
        'href'     => 'index.php?page=receipts',
    ],
];

if (!function_exists('nv_notif_icon_svg')) {
    function nv_notif_icon_svg(string $cat): string
    {
        return match ($cat) {
            'Order'     => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
            'Security'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'Support'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
            'Promotion' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
            'Wallet'    => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
            default     => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>',
        };
    }
}
