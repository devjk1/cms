export function useConferences() {
    const defaultConference = () => {
        return {
            conference_id: null,
            conference: "",
            conference_volume: "",
            conference_issue_number: "",
        };
    };
    const setConference = (conference, target) => {
        if (conference) {
            resetConference(target);
            target.conference_id = conference.id;
            target.conference = conference.name;
            target.conference_volume = conference.volume;
            target.conference_issue_number = conference.issue_number;
        }
    };
    const resetConference = (target) => {
        target.conference_id = null;
        target.conference = "";
        target.conference_volume = "";
        target.conference_issue_number = "";
    };
    const conferenceExtraDetails = (conference) => {
        let result = "";
        let volume = conference.volume ? `vol. ${conference.volume}` : "";
        let issueNumber = conference.issue_number ? `no. ${conference.issue_number}` : "";
        result += volume;
        result += result && issueNumber ? ", " + issueNumber : issueNumber;
        return result;
    };
    const conferenceToString = (name, volume, issueNumber) => {
        let result = "";
        if (name) result += name;
        if (volume) result += `, vol. ${volume}`;
        if (issueNumber) result += `, no. ${issueNumber}`;
        return result;
    };
    return {
        defaultConference,
        setConference,
        resetConference,
        conferenceExtraDetails,
        conferenceToString,
    };
}
