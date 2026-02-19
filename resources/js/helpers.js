const rankNumber = (number) => {
    if (number) {
        let lastDigit = number.charAt(number.length - 1);
        if (lastDigit === "1") {
            return "st";
        } else if (lastDigit === "2") {
            return "nd";
        } else if (lastDigit === "3") {
            return "rd";
        } else {
            return "th";
        }
    }
    return "";
};
const formatMoney = (value) => {
    const formatter = new Intl.NumberFormat("en-US", {
        // style: 'currency',
        currency: "USD",
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return formatter.format(value / 100);
};
const dateFormat = {
    year: "numeric",
    month: "short",
    day: "numeric",
};
const timeFormat = {
    hour: "numeric",
    minute: "numeric",
    timeZoneName: "short",
};
// formats to local time
const formatTime = (timestamp, dateOrTime = "date") => {
    if (!timestamp) {
        return null;
    }
    const formats = {
        date: dateFormat,
        time: timeFormat,
    };
    const format = formats[dateOrTime];
    const formatter = Intl.DateTimeFormat("en-US", format);
    const unformattedDate = new Date(timestamp);
    const offset = unformattedDate.getTimezoneOffset();
    const localUnixTimestamp = unformattedDate.setTime(unformattedDate.getTime() + offset * -60000);
    const localDate = new Date(localUnixTimestamp);
    const formattedLocalDate = formatter.format(localDate);

    return formattedLocalDate;
};
const formatKebabCase = (str) => {
    return str.trim().replace(/\s+/g, "-").toLowerCase();
};
const alternatingRowColors = (index) => {
    const backgroundOdd = "bg-gray-700";
    const backgroundEven = "bg-gray-800";
    return index % 2 === 1 ? backgroundOdd : backgroundEven;
};
// $page.props.auth
// 'create patients'
const hasPermission = (auth, permission) => {
    if (auth.roles.includes("Super Admin")) {
        return true;
    }
    return auth.permissions.includes(permission);
};
const generateKeyForListRendering = () => {
    return Math.random().toString(36).substring(2);
};

export { alternatingRowColors, formatKebabCase, formatMoney, formatTime, generateKeyForListRendering, hasPermission, rankNumber };
