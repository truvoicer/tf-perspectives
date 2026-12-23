import type { ProfileShowProps } from '@truvoicer/tf-perspectives-ui/pages';
import { ProfileShow as ProfileShowComponent } from '@truvoicer/tf-perspectives-ui';

export default function ProfileShow({ profile, perspectives, tab, stats }: ProfileShowProps) {

    return (
        <ProfileShowComponent
            profile={profile}
            perspectives={perspectives}
            tab={tab}
            stats={stats}
        />
    );
}
