<script lang="ts">
    import type { Snippet } from 'svelte';
    import AppContent from '@/components/AppContent.svelte';
    import AppShell from '@/components/AppShell.svelte';
    import AppSidebar from '@/components/AppSidebar.svelte';
    import AppSidebarHeader from '@/components/AppSidebarHeader.svelte';
    import { Toaster } from '@/components/ui/sonner';
    import type { BreadcrumbItem } from '@/types';

    let {
        breadcrumbs = [],
        children,
    }: {
        breadcrumbs?: BreadcrumbItem[];
        children?: Snippet;
    } = $props();
</script>

<AppShell variant="sidebar">
    <AppSidebar />
    <AppContent
        variant="sidebar"
        class="min-h-svh overflow-x-hidden bg-muted/30"
    >
        <AppSidebarHeader {breadcrumbs} />
        <div class="mx-auto flex w-full max-w-[1600px] flex-1 flex-col">
            {@render children?.()}
        </div>
    </AppContent>
    <Toaster />
</AppShell>
