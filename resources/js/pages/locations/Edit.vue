<script setup>
import FormInput from "@/components/form/FormInput.vue";
import InputSearch from "@/components/search/InputSearch.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableText from "@/components/table/TableText.vue";
import { useLocations } from "@/composables/locations.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed, onBeforeMount, ref } from "vue";
import Warning from "@/components/Warning.vue";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const { defaultLocation, setState, setCountry } = useLocations();

const props = defineProps({
    location: {
        type: Object,
        required: true,
    },
    count: {
        type: Number,
        required: true,
    },
});
onBeforeMount(() => {
    formLocation.value = defaultLocation();

    formLocation.value.location_id = props.location.data.id;
    if (props.location.data.city) formLocation.value.location_city_id = props.location.data.city.id;
    if (props.location.data.city) formLocation.value.location_city = props.location.data.city.name;
    if (props.location.data.state) formLocation.value.location_state_id = props.location.data.state.id;
    if (props.location.data.state) formLocation.value.location_state = props.location.data.state.name;
    formLocation.value.location_country_id = props.location.data.country.id;
    formLocation.value.location_country = props.location.data.country.name;
});
const form = useForm({});
const formLocation = ref({});
const submit = () => {
    form.transform((data) => ({
        ...data,
        ...formLocation.value,
    })).post(
        route("locations.update", {
            _method: "PATCH",
            location: props.location.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Location will affect ${props.count} Sources`;
});
const locationName = computed(() => {
    let result = "";
    if (props.location.data.city) result += `${props.location.data.city.name}`;
    if (props.location.data.state) result += `, ${props.location.data.state.name}`;
    if (props.location.data.city || props.location.data.state) {
        result += `, ${props.location.data.country.name}`;
    } else {
        result += props.location.data.country.name;
    }
    return result;
});
</script>

<template>
    <Head>
        <title>Locations Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Location -
            <span>
                {{ locationName }}
            </span>
        </PageHeader>
        <Warning v-if="count" :message="warningMessage" />

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-1">
                    <TableLabel name="ID" />
                </div>
                <div class="col-span-5">
                    <TableLabel
                        name="City"
                        id="location-city"
                    />
                </div>
                <div class="col-span-2">
                    <TableLabel
                        name="State"
                        id="location-state"
                    />
                </div>
                <div class="col-span-4">
                    <TableLabel
                        name="Country"
                        id="location-country"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ location.data.id }}</TableText>
                </div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formLocation.location_city"
                        id="location-city"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-2">
                    <InputSearch
                        v-model="formLocation.location_state"
                        @set-state="setState($event, formLocation)"
                        type="states"
                        :disabled="form.processing"
                        id="location-state"
                    />
                </div>
                <div class="col-span-4">
                    <InputSearch
                        v-model="formLocation.location_country"
                        @set-country="setCountry($event, formLocation)"
                        type="countries"
                        :disabled="form.processing"
                        id="location-country"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.location_city" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.location_state" />
                </div>
                <div class="col-span-4">
                    <TableError :error="form.errors.location_country" />
                </div>
            </div>
        </form>
    </MainSection>

    <FooterSection>
        <div class="flex justify-end">
            <FooterButtonAccent
                type="submit"
                form="form"
                title="Save"
                :disabled="form.processing"
                class="px-16"
            >
                Save
            </FooterButtonAccent>
        </div>
    </FooterSection>
</template>
