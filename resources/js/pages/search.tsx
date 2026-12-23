import { Search as SearchComponent } from '@truvoicer/tf-perspectives-ui';
import { SearchProps } from '@truvoicer/tf-perspectives-ui/pages';

export default function Search({
    perspectives,
    categories,
    popularTags,
    filters,
}: SearchProps) {
    return (
        <SearchComponent
            perspectives={perspectives}
            categories={categories}
            popularTags={popularTags}
            filters={filters}
        />
    );
}
