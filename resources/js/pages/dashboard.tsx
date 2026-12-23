import { Dashboard as DashboardComponent } from '@truvoicer/tf-perspectives-ui';
import type { DashboardProps } from '@truvoicer/tf-perspectives-ui/pages';

export default function Dashboard({ stats, recent_activity }: DashboardProps) {
    return (
        <DashboardComponent stats={stats} recent_activity={recent_activity} />
    );
}
