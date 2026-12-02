import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { edit } from '@/routes/profile';

export default function Dashboard() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">
                        Welcome, {auth.user?.name}
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Manage your account or head to the site.
                    </p>
                </div>

                <div className="flex flex-wrap gap-3">
                    <Button asChild>
                        <Link href="/">View website</Link>
                    </Button>
                    {auth.user?.is_admin ? (
                        <Button asChild variant="outline">
                            <Link href="/admin">Admin panel</Link>
                        </Button>
                    ) : null}
                    <Button asChild variant="outline">
                        <Link href={edit()}>Profile settings</Link>
                    </Button>
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
};
