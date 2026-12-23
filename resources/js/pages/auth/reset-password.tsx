import { ResetPassword as ResetPasswordComponent } from '@truvoicer/tf-perspectives-ui';

export default function ResetPassword({ token, email }: { token: string, email: string }) {
    return (
        <ResetPasswordComponent
            token={token}
            email={email}
        />
    );
}
