#include <iostream>
#include <string>

std::string longestPalindromicSubstring(const std::string& s) {
    int n = s.size();
    int start = 0, maxLen = 1;

    for (int i = 0; i < n; ++i) {
        int l = i, r = i;
        while (l >= 0 && r < n && s[l] == s[r]) --l, ++r;
        if (r - l - 1 > maxLen) maxLen = r - l - 1, start = l + 1;

        l = i, r = i + 1;
        while (l >= 0 && r < n && s[l] == s[r]) --l, ++r;
        if (r - l - 1 > maxLen) maxLen = r - l - 1, start = l + 1;
    }

    return s.substr(start, maxLen);
}

int main() {
    std::string s;
    std::cin >> s;
    std::cout << longestPalindromicSubstring(s) << std::endl;
    return 0;
}