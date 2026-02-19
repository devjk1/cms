export function useJournals() {
    const defaultJournal = () => {
        return {
            journal_id: null,
            journal_title: "",
            journal_volume: "",
            journal_issue_number: "",
        };
    };
    const setJournal = (journal, target) => {
        if (journal) {
            resetJournal(target);
            target.journal_id = journal.id;
            target.journal_title = journal.name;
            target.journal_volume = journal.volume;
            target.journal_issue_number = journal.issue_number;
        }
    };
    const resetJournal = (target) => {
        target.journal_id = null;
        target.journal_title = "";
        target.journal_volume = "";
        target.journal_issue_number = "";
    };
    const journalExtraDetails = (journal) => {
        let result = "";
        let volume = journal.volume ? `vol. ${journal.volume}` : "";
        let issueNumber = journal.issue_number ? `no. ${journal.issue_number}` : "";
        result += volume;
        result += result && issueNumber ? ", " + issueNumber : issueNumber;
        return result;
    };
    const journalToString = (name, volume, issueNumber) => {
        let result = "";
        if (name) result += name;
        if (volume) result += `, vol. ${volume}`;
        if (issueNumber) result += `, no. ${issueNumber}`;
        return result;
    };
    return {
        defaultJournal,
        setJournal,
        resetJournal,
        journalExtraDetails,
        journalToString,
    };
}
