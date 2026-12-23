// packages/truvoicer/tf-perspectives/resources/js/pages/feed.tsx
import { Feed as FeedComponent } from '@truvoicer/tf-perspectives-ui';
import { FeedProps } from '@truvoicer/tf-perspectives-ui/pages';


export default function Feed({  stats }: FeedProps) {

    return (
        <FeedComponent
            stats={stats}
        />
    );
}
