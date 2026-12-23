import { Bookmarks as BookmarksComponent } from '@truvoicer/tf-perspectives-ui';
import { BookmarksProps } from '@truvoicer/tf-perspectives-ui/pages';

export default function Bookmarks({ perspectives }: BookmarksProps) {

    return (
        <BookmarksComponent  perspectives={perspectives} />
    );
}
