import { VerifyEmail as VerifyEmailComponent } from '@truvoicer/tf-perspectives-ui';

export default function VerifyEmail({ status }: { status?: string }) {
    return (
        <VerifyEmailComponent
            status={status}
        />
    );
}
