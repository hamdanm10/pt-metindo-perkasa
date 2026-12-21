<?php

declare(strict_types=1);

namespace App\Services\Dashboard;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * The dashboard menu. Add an item here when a feature gets its page. Hiding an item is
 * not access control: the route stays protected by middleware and policies.
 */
class DashboardMenu
{
    /**
     * Dropdown buttons that gather related items inside a group, with their icon. Items point to one with `parent`.
     */
    private const PARENTS = [
        'processes' => ['label' => 'dashboard.nav.parents.processes', 'icon' => 'cube'],
        'contact' => ['label' => 'dashboard.nav.parents.contact', 'icon' => 'phone'],
        'clients' => ['label' => 'dashboard.nav.parents.clients', 'icon' => 'users'],
        'qa' => ['label' => 'dashboard.nav.parents.qa', 'icon' => 'chat'],
        'purchases' => ['label' => 'dashboard.nav.parents.purchases', 'icon' => 'document'],
        'histories' => ['label' => 'dashboard.nav.parents.histories', 'icon' => 'clock'],
        'landing' => ['label' => 'dashboard.nav.parents.landing_content', 'icon' => 'document'],
    ];

    /**
     * @return list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null, roles: list<Role>}>
     */
    private function items(): array
    {
        return [
            ['route' => 'app.dashboard', 'label' => 'dashboard.nav.home', 'active' => 'app.dashboard', 'icon' => 'home', 'group' => 'menu', 'parent' => null, 'roles' => Role::staffArea()],
            ['route' => 'app.articles.index', 'label' => 'dashboard.nav.articles', 'active' => 'app.articles.*', 'icon' => 'document', 'group' => 'content', 'parent' => null, 'roles' => Role::staffArea()],
            ['route' => 'app.services.index', 'label' => 'dashboard.nav.services', 'active' => 'app.services.*', 'icon' => 'wrench', 'group' => 'content', 'parent' => null, 'roles' => [Role::Admin]],
            ['route' => 'app.process-categories.index', 'label' => 'dashboard.nav.process_categories', 'active' => 'app.process-categories.*', 'icon' => 'cube', 'group' => 'content', 'parent' => 'processes', 'roles' => [Role::Admin]],
            ['route' => 'app.processes.index', 'label' => 'dashboard.nav.processes', 'active' => 'app.processes.*', 'icon' => 'cube', 'group' => 'content', 'parent' => 'processes', 'roles' => [Role::Admin]],
            ['route' => 'app.products.index', 'label' => 'dashboard.nav.products', 'active' => 'app.products.*', 'icon' => 'cube', 'group' => 'content', 'parent' => 'processes', 'roles' => [Role::Admin]],
            ['route' => 'app.chat.index', 'label' => 'dashboard.nav.chat', 'active' => 'app.chat.*', 'icon' => 'question', 'group' => 'content', 'parent' => 'contact', 'roles' => [Role::Admin]],
            ['route' => 'app.whatsapp.index', 'label' => 'dashboard.nav.whatsapp', 'active' => 'app.whatsapp.*', 'icon' => 'phone', 'group' => 'content', 'parent' => 'contact', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.company', 'label' => 'dashboard.nav.landing_company', 'active' => 'app.landing-content.company', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.home', 'label' => 'dashboard.nav.landing_home', 'active' => 'app.landing-content.home', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.pages', 'label' => 'dashboard.nav.landing_pages', 'active' => 'app.landing-content.pages', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.footer', 'label' => 'dashboard.nav.landing_footer', 'active' => 'app.landing-content.footer', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.seo', 'label' => 'dashboard.nav.landing_seo', 'active' => 'app.landing-content.seo', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-content.photos', 'label' => 'dashboard.nav.landing_photos', 'active' => 'app.landing-content.photos', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-offices.index', 'label' => 'dashboard.nav.landing_offices', 'active' => 'app.landing-offices.*', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-marketplaces.index', 'label' => 'dashboard.nav.landing_marketplaces', 'active' => 'app.landing-marketplaces.*', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-clients.index', 'label' => 'dashboard.nav.landing_clients', 'active' => 'app.landing-clients.*', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-partners.index', 'label' => 'dashboard.nav.landing_partners', 'active' => 'app.landing-partners.*', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.landing-testimonials.index', 'label' => 'dashboard.nav.landing_testimonials', 'active' => 'app.landing-testimonials.*', 'icon' => 'document', 'group' => 'content', 'parent' => 'landing', 'roles' => [Role::Admin]],
            ['route' => 'app.staff.index', 'label' => 'dashboard.nav.staff', 'active' => 'app.staff.*', 'icon' => 'briefcase', 'group' => 'users', 'parent' => null, 'roles' => [Role::Admin]],
            ['route' => 'app.customers.index', 'label' => 'dashboard.nav.customers', 'active' => 'app.customers.*', 'icon' => 'users', 'group' => 'users', 'parent' => 'clients', 'roles' => [Role::Admin]],
            ['route' => 'app.distributors.index', 'label' => 'dashboard.nav.distributors', 'active' => 'app.distributors.*', 'icon' => 'truck', 'group' => 'users', 'parent' => 'clients', 'roles' => [Role::Admin]],
            ['route' => 'app.customer-inquiries.index', 'label' => 'dashboard.nav.customer_inquiries', 'active' => 'app.customer-inquiries.*', 'icon' => 'chat', 'group' => 'support', 'parent' => 'qa', 'roles' => Role::staffArea()],
            ['route' => 'app.distributor-inquiries.index', 'label' => 'dashboard.nav.distributor_inquiries', 'active' => 'app.distributor-inquiries.*', 'icon' => 'chat', 'group' => 'support', 'parent' => 'qa', 'roles' => Role::staffArea()],
            ['route' => 'app.customer-histories.index', 'label' => 'dashboard.nav.customer_histories', 'active' => 'app.customer-histories.*', 'icon' => 'clock', 'group' => 'support', 'parent' => 'histories', 'roles' => Role::staffArea()],
            ['route' => 'app.distributor-histories.index', 'label' => 'dashboard.nav.distributor_histories', 'active' => 'app.distributor-histories.*', 'icon' => 'clock', 'group' => 'support', 'parent' => 'histories', 'roles' => Role::staffArea()],
            ['route' => 'app.history-types.index', 'label' => 'dashboard.nav.history_types', 'active' => 'app.history-types.*', 'icon' => 'clock', 'group' => 'support', 'parent' => 'histories', 'roles' => [Role::Admin]],
            ['route' => 'app.customer-purchases.index', 'label' => 'dashboard.nav.customer_purchases', 'active' => 'app.customer-purchases.*', 'icon' => 'document', 'group' => 'sales', 'parent' => 'purchases', 'roles' => Role::staffArea()],
            ['route' => 'app.distributor-purchases.index', 'label' => 'dashboard.nav.distributor_purchases', 'active' => 'app.distributor-purchases.*', 'icon' => 'document', 'group' => 'sales', 'parent' => 'purchases', 'roles' => Role::staffArea()],
            ['route' => 'customer.dashboard', 'label' => 'dashboard.nav.home', 'active' => 'customer.dashboard', 'icon' => 'home', 'group' => 'menu', 'parent' => null, 'roles' => [Role::Customer]],
            ['route' => 'customer.inquiries.index', 'label' => 'dashboard.nav.inquiries', 'active' => 'customer.inquiries.*', 'icon' => 'chat', 'group' => 'support', 'parent' => null, 'roles' => [Role::Customer]],
            ['route' => 'customer.histories.index', 'label' => 'dashboard.nav.histories', 'active' => 'customer.histories.*', 'icon' => 'clock', 'group' => 'support', 'parent' => null, 'roles' => [Role::Customer]],
            ['route' => 'customer.purchases.index', 'label' => 'dashboard.nav.purchases', 'active' => 'customer.purchases.*', 'icon' => 'document', 'group' => 'sales', 'parent' => null, 'roles' => [Role::Customer]],
            ['route' => 'distributor.dashboard', 'label' => 'dashboard.nav.home', 'active' => 'distributor.dashboard', 'icon' => 'home', 'group' => 'menu', 'parent' => null, 'roles' => [Role::Distributor]],
            ['route' => 'distributor.inquiries.index', 'label' => 'dashboard.nav.inquiries', 'active' => 'distributor.inquiries.*', 'icon' => 'chat', 'group' => 'support', 'parent' => null, 'roles' => [Role::Distributor]],
            ['route' => 'distributor.histories.index', 'label' => 'dashboard.nav.histories', 'active' => 'distributor.histories.*', 'icon' => 'clock', 'group' => 'support', 'parent' => null, 'roles' => [Role::Distributor]],
            ['route' => 'distributor.purchases.index', 'label' => 'dashboard.nav.purchases', 'active' => 'distributor.purchases.*', 'icon' => 'document', 'group' => 'sales', 'parent' => null, 'roles' => [Role::Distributor]],
        ];
    }

    /**
     * The items this user may open, in order.
     *
     * @return list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>
     */
    public function forUser(User $user): array
    {
        $menu = [];

        foreach ($this->items() as $item) {
            if (in_array($user->role, $item['roles'], true) && Route::has($item['route'])) {
                $menu[] = ['route' => $item['route'], 'label' => $item['label'], 'active' => $item['active'], 'icon' => $item['icon'], 'group' => $item['group'], 'parent' => $item['parent']];
            }
        }

        return $menu;
    }

    /**
     * The same items under their group labels (Menu, Content, User Management). A group with no item is left out.
     * `items` is the flat list; `entries` is what the sidebar draws: single items and dropdowns that gather the items sharing a `parent`.
     *
     * @return list<array{label: string, items: list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>, entries: list<array{label: string, icon: string, items: list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>}|array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>}>
     */
    public function groupsForUser(User $user): array
    {
        $groups = [];

        foreach ($this->forUser($user) as $item) {
            $groups[$item['group']]['label'] = 'dashboard.groups.'.$item['group'];
            $groups[$item['group']]['items'][] = $item;
        }

        foreach ($groups as &$group) {
            $group['entries'] = $this->entries($group['items']);
        }
        unset($group);

        return array_values($groups);
    }

    /**
     * A parent with a single visible item is drawn as that item, since a dropdown of one is pointless.
     *
     * @param  list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>  $items
     * @return list<array{label: string, icon: string, items: list<array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>}|array{route: string, label: string, active: string, icon: string, group: string, parent: string|null}>
     */
    private function entries(array $items): array
    {
        $slots = [];
        $children = [];

        foreach ($items as $item) {
            $parent = $item['parent'];

            if ($parent === null) {
                $slots[] = $item;
            } else {
                if (! isset($children[$parent])) {
                    $slots[] = $parent;
                }
                $children[$parent][] = $item;
            }
        }

        $entries = [];

        foreach ($slots as $slot) {
            if (! is_string($slot)) {
                $entries[] = $slot;
            } elseif (count($children[$slot]) === 1) {
                $entries[] = $children[$slot][0];
            } else {
                $entries[] = ['label' => self::PARENTS[$slot]['label'], 'icon' => self::PARENTS[$slot]['icon'], 'items' => $children[$slot]];
            }
        }

        return $entries;
    }
}
