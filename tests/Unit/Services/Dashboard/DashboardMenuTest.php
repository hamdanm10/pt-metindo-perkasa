<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Dashboard;

use App\Models\User;
use App\Services\Dashboard\DashboardMenu;
use Tests\TestCase;

class DashboardMenuTest extends TestCase
{
    public function test_admin_gets_the_home_the_content_the_accounts_and_the_questions(): void
    {
        $menu = (new DashboardMenu)->forUser(User::factory()->admin()->make());

        $this->assertSame(['app.dashboard', 'app.articles.index', 'app.services.index', 'app.process-categories.index', 'app.processes.index', 'app.products.index', 'app.chat.index', 'app.whatsapp.index', 'app.landing-content.company', 'app.landing-content.home', 'app.landing-content.pages', 'app.landing-content.footer', 'app.landing-content.seo', 'app.landing-content.photos', 'app.landing-offices.index', 'app.landing-marketplaces.index', 'app.landing-clients.index', 'app.landing-partners.index', 'app.landing-testimonials.index', 'app.staff.index', 'app.customers.index', 'app.distributors.index', 'app.customer-inquiries.index', 'app.distributor-inquiries.index', 'app.customer-histories.index', 'app.distributor-histories.index', 'app.history-types.index', 'app.customer-purchases.index', 'app.distributor-purchases.index'], array_column($menu, 'route'));
    }

    public function test_staff_gets_the_home_the_articles_and_the_questions(): void
    {
        $menu = (new DashboardMenu)->forUser(User::factory()->staff()->make());

        $this->assertSame(['app.dashboard', 'app.articles.index', 'app.customer-inquiries.index', 'app.distributor-inquiries.index', 'app.customer-histories.index', 'app.distributor-histories.index', 'app.customer-purchases.index', 'app.distributor-purchases.index'], array_column($menu, 'route'));
    }

    public function test_customers_get_the_customer_home_and_the_questions(): void
    {
        $menu = (new DashboardMenu)->forUser(User::factory()->customer()->make());

        $this->assertSame(['customer.dashboard', 'customer.inquiries.index', 'customer.histories.index', 'customer.purchases.index'], array_column($menu, 'route'));
    }

    public function test_distributors_get_their_own_home_and_questions(): void
    {
        $menu = (new DashboardMenu)->forUser(User::factory()->distributor()->make());

        $this->assertSame(['distributor.dashboard', 'distributor.inquiries.index', 'distributor.histories.index', 'distributor.purchases.index'], array_column($menu, 'route'));
    }

    public function test_admin_items_are_grouped_under_menu_content_and_user_management_with_icons(): void
    {
        $groups = (new DashboardMenu)->groupsForUser(User::factory()->admin()->make());

        $this->assertSame(['dashboard.groups.menu', 'dashboard.groups.content', 'dashboard.groups.users', 'dashboard.groups.support', 'dashboard.groups.sales'], array_column($groups, 'label'));
        $this->assertSame(['app.dashboard'], array_column($groups[0]['items'], 'route'));
        $this->assertSame(['app.articles.index', 'app.services.index', 'app.process-categories.index', 'app.processes.index', 'app.products.index', 'app.chat.index', 'app.whatsapp.index', 'app.landing-content.company', 'app.landing-content.home', 'app.landing-content.pages', 'app.landing-content.footer', 'app.landing-content.seo', 'app.landing-content.photos', 'app.landing-offices.index', 'app.landing-marketplaces.index', 'app.landing-clients.index', 'app.landing-partners.index', 'app.landing-testimonials.index'], array_column($groups[1]['items'], 'route'));
        $this->assertSame(['app.staff.index', 'app.customers.index', 'app.distributors.index'], array_column($groups[2]['items'], 'route'));
        $this->assertSame(['app.customer-inquiries.index', 'app.distributor-inquiries.index', 'app.customer-histories.index', 'app.distributor-histories.index', 'app.history-types.index'], array_column($groups[3]['items'], 'route'));
        $this->assertSame(['app.customer-purchases.index', 'app.distributor-purchases.index'], array_column($groups[4]['items'], 'route'));
        $this->assertSame(['home', 'document', 'wrench', 'cube', 'cube', 'cube', 'question', 'phone', 'document', 'document', 'document', 'document', 'document', 'document', 'document', 'document', 'document', 'document', 'document', 'briefcase', 'users', 'truck', 'chat', 'chat', 'clock', 'clock', 'clock', 'document', 'document'], array_column(array_merge(...array_column($groups, 'items')), 'icon'));
    }

    public function test_related_items_are_gathered_into_dropdown_entries_and_a_lone_item_stays_a_plain_item(): void
    {
        $groups = (new DashboardMenu)->groupsForUser(User::factory()->admin()->make());

        $this->assertSame(['app.articles.index', 'app.services.index', 'dashboard.nav.parents.processes', 'dashboard.nav.parents.contact', 'dashboard.nav.parents.landing_content'], array_map(fn (array $entry): string => $entry['route'] ?? $entry['label'], $groups[1]['entries']));
        $this->assertSame(['app.staff.index', 'dashboard.nav.parents.clients'], array_map(fn (array $entry): string => $entry['route'] ?? $entry['label'], $groups[2]['entries']));
        $this->assertSame(['dashboard.nav.parents.qa', 'dashboard.nav.parents.histories'], array_column($groups[3]['entries'], 'label'));
        $this->assertSame(['dashboard.nav.parents.purchases'], array_column($groups[4]['entries'], 'label'));

        $staff = (new DashboardMenu)->groupsForUser(User::factory()->staff()->make());
        $this->assertSame('dashboard.nav.parents.qa', $staff[2]['entries'][0]['label']);
        $this->assertSame(['dashboard.nav.parents.purchases'], array_column($staff[3]['entries'], 'label'));
        $this->assertSame(['app.customer-purchases.index', 'app.distributor-purchases.index'], array_column($staff[3]['entries'][0]['items'] ?? [], 'route'));

        $portal = (new DashboardMenu)->groupsForUser(User::factory()->customer()->make());
        $this->assertSame(['customer.inquiries.index', 'customer.histories.index'], array_column($portal[1]['entries'], 'route'));
    }

    public function test_a_group_without_items_is_left_out(): void
    {
        $groups = (new DashboardMenu)->groupsForUser(User::factory()->staff()->make());

        $this->assertSame(['dashboard.groups.menu', 'dashboard.groups.content', 'dashboard.groups.support', 'dashboard.groups.sales'], array_column($groups, 'label'));
    }
}
