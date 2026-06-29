<?php

function error()
{
    include __DIR__ . '/error.php';
}

function show_login_page()
{
    include __DIR__ . '/pages/login.php';
}

function show_dashboard_page()
{
    include __DIR__ . '/pages/dashboard.php';
}

function show_profile_page()
{
    include __DIR__ . '/pages/profile.php';
}
function show_edit_profile_page()
{
    include __DIR__ . '/pages/edit_profile.php';
}


function show_investments_page()
{
    include __DIR__ . '/pages/my_investments.php';
}

function show_view_investments_page()
{
    include __DIR__ . '/pages/view_investment.php';
}
 
function show_my_bank_page()
{
    include __DIR__ . '/pages/my_bank.php';
}
function show_investors_page()
{
    include __DIR__ . '/pages/investors.php';
}
function show_change_password_page()
{
    include __DIR__ . '/pages/change-password.php';
}

//new
function show_return_profit_branch_page()
{
    include __DIR__ . '/pages/return_profit_branch.php';
}

function show_pay_out_transaction_page()
{
    include __DIR__ . '/pages/pay-out-transaction.php';
}

$base_path = '/';
// $request_uri = str_replace($base_path, '', explode('?', $_SERVER['REQUEST_URI'])[0]);
$request_uri = ltrim(explode('?', $_SERVER['REQUEST_URI'])[0], '/');


switch ($request_uri) {
    case '':
        include __DIR__ . '/pages/admin_login.php';
        break;
 
    case 'dashboard':
        include __DIR__ . '/pages/dashboard.php';
        break;

    case 'categories':
        include __DIR__ . '/pages/categories.php';
        break;

    case 'products':
        include __DIR__ . '/pages/products.php';
        break;

     case 'product/view':
        include __DIR__ . '/pages/view_product.php';
        break;

      case 'dealers':
        include __DIR__ . '/pages/dealers.php';
        break;

      case 'dealer/view':
        include __DIR__ . '/pages/dealer_view.php';
        break;

      case 'salesmen':
        include __DIR__ . '/pages/salesmen.php';
        break;
      case 'plants':
        include __DIR__ . '/pages/plants.php';
        break;

        case 'plant/view':
        include __DIR__ . '/pages/plant_view.php';
        break;

      case 'orders':
        include __DIR__ . '/pages/orders.php';
        break;

       case 'order/view':
        include __DIR__ . '/pages/order_view.php';
        break;

      case 'stock':
        include __DIR__ . '/pages/stock.php';
        break;

      case 'returns':
        include __DIR__ . '/pages/returns.php';
        break;

      case 'return/view':
        include __DIR__ . '/pages/return_view.php';
        break;

      case 'reports':
        include __DIR__ . '/pages/reports.php';
        break;

      case 'settings':
        include __DIR__ . '/pages/settings.php';
        break;

      case 'pricing':
        include __DIR__ . '/pages/pricing.php';
        break;

      case 'invoice':
        include __DIR__ . '/pages/invoice.php';
        break;

    case 'profile':
        show_profile_page();
        break;

    case 'profile/edit':
        show_edit_profile_page();
        break;

    case 'investments':
        show_investments_page();
        break;

    case 'investment/view':
        show_view_investments_page();
        break;

    case 'wallet':
        show_my_bank_page();
        break;

     case 'investors':
        show_investors_page();
        break;

      case 'change-password':
        show_change_password_page();
        break;
      
    //new
    case 'my-profits':
        show_return_profit_branch_page();
        break;
    case 'pay-out-transaction':
        show_pay_out_transaction_page();
        break;

    //new
    case 'plant/dashboard':
        include __DIR__ . '/pages/plants_dashboard.php';
        break; 
        
    case 'plant/order':
        include __DIR__ . '/pages/plant_orders.php';
        break;

    case 'plant/settings':
        include __DIR__ . '/pages/plant_settings.php';
        break; 
        
    case 'plant/order/view':
        include __DIR__ . '/pages/plant_order_view.php';
        break;    
    

    //  case 'findme': 
    //     include __DIR__ . '/findme.php';
    //     break;
    //          case 'findme/': 
    //     include __DIR__ . '/findme.php';
    //     break;

    //  case 'qr': 
    //     include __DIR__ . '/qr.php';
    //     break;
    //          case 'qr/': 
    //     include __DIR__ . '/qr.php';
    //     break;

    // Policy File section

    case 'documents': 
        include __DIR__ . '/documents.php';
        break;

    case 'legal-compliance-policies-for-mybizla-app': 
        include __DIR__ . '/policy-documents/LegalCompliancePoliciesforMyBizlaApp.php';
        break;

    case 'financial-transaction-policies': 
        include __DIR__ . '/policy-documents/FinancialTransactionPolicies.php';
        break;

    case 'security-data-protection-policies': 
        include __DIR__ . '/policy-documents/SecurityDataProtectionPolicies.php';
        break;

    case 'user-community-policies': 
        include __DIR__ . '/policy-documents/UserCommunityPolicies.php';
        break;

    case 'support-communication-policies': 
        include __DIR__ . '/policy-documents/SupportCommunicationPolicies.php';
        break;

    case 'compliance-regulatory-policies': 
        include __DIR__ . '/policy-documents/ComplianceRegulatoryPolicies.php';
        break;

    case 'exit-termination-policies': 
        include __DIR__ . '/policy-documents/ExitTerminationPolicies.php';
        break;
         
    default:
        error();
        break;
}
